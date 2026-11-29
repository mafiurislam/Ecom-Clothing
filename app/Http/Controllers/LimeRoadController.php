<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Look;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LimeRoadController extends Controller
{
    /**
     * Auto-initialize SQLite database & seed if tables are missing or empty
     */
    private function ensureDatabaseReady(): void
    {
        try {
            if (!Schema::hasTable('site_settings') || !Schema::hasTable('products')) {
                Artisan::call('migrate', ['--force' => true]);
            }
            if (Product::count() === 0) {
                (new \Database\Seeders\DatabaseSeeder())->run();
            }
        } catch (\Throwable $e) {
            $dbPath = database_path('database.sqlite');
            if (!file_exists($dbPath)) {
                @touch($dbPath);
            }
            Artisan::call('migrate', ['--force' => true]);
            if (Product::count() === 0) {
                (new \Database\Seeders\DatabaseSeeder())->run();
            }
        }
    }

    /**
     * 1:1 LimeRoad Desktop & Mobile Storefront
     */
    public function index(Request $request)
    {
        $this->ensureDatabaseReady();

        $settings = SiteSetting::getAllKeyed();
        $segment = $request->query('segment', 'women');
        if (!in_array($segment, ['all', 'women', 'men', 'kids', 'home', 'offers'])) {
            $segment = 'women';
        }

        $categorySlug = $request->query('category');
        $search = trim((string) ($request->query('q', '') ?: $request->query('search', '')));
        $sort = $request->query('sort', 'popular');
        $priceFilter = $request->query('price', '');
        $brandFilter = $request->query('brand', '');
        $feedTab = $request->query('feed', 'all'); // all, looks, products, under499

        $allCategories = Category::orderBy('sort_order')->get();
        $intent = $search !== '' ? $this->resolveSearchIntent($search) : ['segment' => null, 'category_slugs' => []];

        if ($search !== '' && !empty($intent['segment'])) {
            $segment = $intent['segment'];
        }

        $effectiveSegment = $segment === 'offers' ? 'all' : $segment;
        $categories = $effectiveSegment === 'all'
            ? $allCategories
            : $allCategories->where('segment', $effectiveSegment)->values();

        $banners = Banner::where('is_active', true)
            ->when($effectiveSegment !== 'all', function ($q) use ($effectiveSegment) {
                $q->whereIn('segment', [$effectiveSegment, 'all']);
            })
            ->orderBy('sort_order')
            ->get();

        $productsQuery = Product::with(['category', 'reviews']);

        if ($segment === 'offers' && $search === '') {
            $productsQuery->where('discount_percent', '>=', 70);
        } elseif ($effectiveSegment !== 'all' && !$categorySlug && $search === '') {
            $productsQuery->where('segment', $effectiveSegment);
        }

        $activeCategory = null;
        if ($categorySlug) {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $productsQuery->where('category_id', $activeCategory->id);
                $segment = $activeCategory->segment;
                $categories = $allCategories->where('segment', $segment)->values();
            }
        }

        if ($search !== '') {
            $this->applySmartSearchToQuery($productsQuery, $search, $intent);
        }

        if ($brandFilter !== '') {
            $productsQuery->where('brand', 'like', "%{$brandFilter}%");
        }

        if ($priceFilter === 'under499' || $feedTab === 'under499') {
            $productsQuery->where('price', '<=', 499);
        } elseif ($priceFilter === '500to799') {
            $productsQuery->whereBetween('price', [500, 799]);
        } elseif ($priceFilter === 'above800') {
            $productsQuery->where('price', '>=', 800);
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'discount' => $productsQuery->orderBy('discount_percent', 'desc'),
            'rating' => $productsQuery->orderBy('rating', 'desc'),
            'newest' => $productsQuery->latest(),
            default => $productsQuery->orderByDesc('is_trending')->orderByDesc('likes_count'),
        };

        $products = $productsQuery->get();

        // Only pad with fallback products if 0 results matched so category searches stay 100% pure!
        if ($products->count() === 0) {
            $fallbackSegment = in_array($effectiveSegment, ['women', 'men', 'kids', 'home']) ? $effectiveSegment : 'women';
            $products = Product::with(['category', 'reviews'])
                ->when($effectiveSegment !== 'all', fn($fq) => $fq->where('segment', $fallbackSegment))
                ->orderByDesc('is_trending')
                ->take(16)
                ->get();
        }

        $looksQuery = Look::query();
        if ($effectiveSegment !== 'all' && !$search) {
            $looksQuery->where('segment', $effectiveSegment);
        }
        if ($search !== '') {
            $searchTerms = $this->expandSearchTerms($search);
            $looksQuery->where(function ($lq) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $lq->orWhere('title', 'like', "%{$term}%")
                       ->orWhere('curator_name', 'like', "%{$term}%");
                }
            });
        }
        $looks = $looksQuery->orderByDesc('likes_count')->get();

        $coupons = Coupon::where('is_active', true)->get();
        $allProductsCatalog = Product::with(['category', 'reviews'])->get();
        $brandsList = Product::select('brand')->distinct()->orderBy('brand')->pluck('brand');
        $recentOrders = Order::with('items')->latest()->take(15)->get();

        return view('limeroad.app', compact(
            'settings',
            'segment',
            'allCategories',
            'categories',
            'activeCategory',
            'banners',
            'products',
            'looks',
            'coupons',
            'allProductsCatalog',
            'brandsList',
            'recentOrders',
            'search',
            'sort',
            'priceFilter',
            'brandFilter',
            'feedTab'
        ));
    }

    /**
     * Live AJAX Search Endpoint: Returns matching categories, keyword suggestions & products (supports 1-2 char prefix + category voice/text search)
     */
    public function liveSearch(Request $request)
    {
        $this->ensureDatabaseReady();

        $q = trim((string) ($request->query('q', '') ?: $request->query('search', '')));
        $seg = strtolower(trim((string) $request->query('segment', 'all')));

        $intent = $q !== '' ? $this->resolveSearchIntent($q) : ['segment' => null, 'category_slugs' => []];
        $query = Product::with('category');

        if (!empty($intent['segment'])) {
            $query->where('segment', $intent['segment']);
        } elseif (in_array($seg, ['women', 'men', 'kids', 'home'])) {
            $query->where('segment', $seg);
        } elseif (in_array($seg, ['boys', 'girls'])) {
            $query->where('segment', 'kids');
        }

        if ($q !== '') {
            $this->applySmartSearchToQuery($query, $q, $intent);
        }

        $products = $query->orderByDesc('is_trending')->take(48)->get();

        if ($products->count() === 0) {
            $products = Product::with('category')->orderByDesc('is_trending')->take(16)->get();
        }

        // Also find matching categories for 1-2+ character prefix or category intent
        $matchedCategories = Category::query()
            ->when(!empty($intent['category_slugs']), fn($cq) => $cq->whereIn('slug', $intent['category_slugs']))
            ->when(empty($intent['category_slugs']) && !empty($intent['segment']), fn($cq) => $cq->where('segment', $intent['segment']))
            ->when(empty($intent['category_slugs']) && empty($intent['segment']) && $q !== '', function ($cq) use ($q) {
                $terms = $this->expandSearchTerms($q);
                $cq->where(function ($sub) use ($terms) {
                    foreach ($terms as $t) {
                        $sub->orWhere('name', 'like', "%{$t}%")
                            ->orWhere('slug', 'like', "%{$t}%");
                    }
                });
            })
            ->orderBy('sort_order')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'query' => $q,
            'intent' => $intent,
            'categories' => $matchedCategories,
            'count' => $products->count(),
            'products' => $products,
        ]);
    }

    /**
     * Resolve exact Category or Segment intent when user speaks/types a category name
     * e.g. "শুজ / জুতো / shoes", "ওম্যান / মহিলা / women", "বয়েজ / ছেলে / boys", "কিডস / বাচ্চাদের / kids", etc.
     */
    protected function resolveSearchIntent(string $rawSearch): array
    {
        $lower = mb_strtolower(trim($rawSearch), 'UTF-8');
        if ($lower === '') {
            return ['segment' => null, 'category_slugs' => []];
        }

        $segment = null;
        $categorySlugs = [];

        // 1. Direct Category Name / Voice Command Mappings
        $categoryKeywordRules = [
            // Shoes / Footwear ("শুজ", "জুতো", "shoes", "footwear")
            [
                'keywords' => ['শুজ', 'সুজ', 'শ্যুজ', 'জুতো', 'জুতা', 'ফুটওয়্যার', 'ফুটওয়্যার', 'স্যান্ডেল', 'স্নিকার্স', 'হিল', 'বুট', 'shoe', 'shoes', 'footwear', 'sandal', 'sandals', 'sneaker', 'sneakers', 'heels', 'boots'],
                'slugs' => ['women-footwear', 'men-footwear', 'kids-footwear'],
            ],
            // Boys ("বয়েজ", "ছেলে", "ছেলেদের", "boys")
            [
                'keywords' => ['বয়েজ', 'বয়েজ', 'বয়', 'বয়', 'ছেলে', 'ছেলেদের', 'boy', 'boys'],
                'slugs' => ['kids-boys-sets', 'boys-winterwear', 'boys-shirts', 'boys-t-shirts', 'boys-twin-sets', 'kids-ethnic', 'kids-footwear'],
                'segment' => 'kids',
            ],
            // Girls ("গার্লস", "মেয়ে", "ফ্রক", "girls")
            [
                'keywords' => ['গার্লস', 'গার্ল', 'মেয়ে', 'ফ্রক', 'girl', 'girls', 'frock', 'frocks'],
                'slugs' => ['kids-girls-dresses', 'girls-winterwear', 'girls-twin-sets', 'girls-ethnic-wear', 'girls-frocks', 'kids-ethnic', 'kids-footwear'],
                'segment' => 'kids',
            ],
            // Sarees ("শাড়ি", "শাড়ি", "saree")
            [
                'keywords' => ['শাড়ি', 'শাড়ি', 'সাড়ি', 'সারি', 'বেনারসি', 'কাঞ্জিভরম', 'saree', 'sarees', 'sari'],
                'slugs' => ['women-sarees'],
                'segment' => 'women',
            ],
            // Kurtis & Kurtas ("কুর্তি", "কুর্তা", "পাঞ্জাবি", "kurti", "kurta")
            [
                'keywords' => ['কুর্তি', 'কুর্তা', 'কামিজ', 'পাঞ্জাবি', 'আনারকলি', 'kurti', 'kurtis', 'kurta', 'kurtas'],
                'slugs' => ['women-kurtas', 'women-ethnic-sets', 'men-kurtas'],
            ],
            // T-Shirts ("টি-শার্ট", "টিশার্ট", "t-shirt")
            [
                'keywords' => ['টি-শার্ট', 'টিশার্ট', 'টি শার্ট', 'পোলো', 't-shirt', 't-shirts', 'tshirt', 'tshirts', 'tee', 'tees', 'polo'],
                'slugs' => ['men-tshirts', 'boys-t-shirts'],
            ],
            // Shirts ("শার্ট", "সার্ট", "shirt") — only if not t-shirt
            [
                'keywords' => ['শার্ট', 'সার্ট', 'শ্যাকেট', 'shirt', 'shirts', 'shacket', 'shackets'],
                'exclude' => ['টি-শার্ট', 'টিশার্ট', 'টি শার্ট', 't-shirt', 't-shirts', 'tshirt', 'tshirts', 'সোয়েটশার্ট', 'sweatshirt'],
                'slugs' => ['men-shirts', 'men-shackets', 'boys-shirts'],
            ],
            // Jeans & Denim ("জিন্স", "ডেনিম", "jeans")
            [
                'keywords' => ['জিন্স', 'জিনস', 'ডেনিম', 'jeans', 'jean', 'denim'],
                'slugs' => ['women-bottoms', 'men-jeans'],
            ],
            // Trousers & Bottoms ("ট্রাউজার", "প্যান্ট", "পালাজো", "বটমওয়্যার")
            [
                'keywords' => ['ট্রাউজার', 'প্যান্ট', 'প্যান্টস', 'পালাজো', 'বটম', 'বটমওয়্যার', 'trouser', 'trousers', 'pant', 'pants', 'palazzo', 'bottom', 'bottoms'],
                'slugs' => ['women-bottoms', 'men-trousers', 'men-formal-trousers'],
            ],
            // Dresses & Gowns ("ড্রেস", "গাউন", "dress")
            [
                'keywords' => ['ড্রেস', 'গাউন', 'ম্যাক্সি', 'dress', 'dresses', 'gown', 'maxi'],
                'slugs' => ['women-dresses', 'kids-girls-dresses', 'girls-frocks'],
            ],
            // Tops & Blouses ("টপ", "টপস", "ব্লাউজ", "top")
            [
                'keywords' => ['টপ', 'টপস', 'ব্লাউজ', 'টিউনিক', 'top', 'tops', 'blouse', 'tunic'],
                'slugs' => ['women-tops'],
                'segment' => 'women',
            ],
            // Sweatshirts & Hoodies ("সোয়েটশার্ট", "হুডি", "sweatshirt", "hoodie")
            [
                'keywords' => ['সোয়েটশার্ট', 'সোয়েটশার্ট', 'হুডি', 'sweatshirt', 'sweatshirts', 'hoodie', 'hoodies'],
                'slugs' => ['women-sweatshirts', 'men-sweatshirts', 'boys-winterwear', 'girls-winterwear'],
            ],
            // Jackets & Blazers ("জ্যাকেট", "ব্লেজার", "কোট", "jacket")
            [
                'keywords' => ['জ্যাকেট', 'ব্লেজার', 'কোট', 'বোম্বার', 'jacket', 'jackets', 'blazer', 'blazers', 'bomber'],
                'slugs' => ['women-jackets', 'men-bomber-jackets', 'men-casual-jacket', 'men-winter', 'women-winter'],
            ],
            // Winterwear & Sweaters ("শীতকালীন", "শীত", "উইন্টার", "সোয়েটার", "পুলওভার", "কার্ডিগান")
            [
                'keywords' => ['শীতকালীন', 'শীতের', 'শীত', 'উইন্টার', 'সোয়েটার', 'সোয়েটার', 'পুলওভার', 'কার্ডিগান', 'winter', 'winterwear', 'sweater', 'sweaters', 'pullover', 'pullovers', 'cardigan'],
                'slugs' => ['women-winter', 'women-sweatshirts', 'women-jackets', 'men-winter', 'men-sweatshirts', 'men-pullovers', 'men-bomber-jackets', 'men-casual-jacket', 'girls-winterwear', 'boys-winterwear'],
            ],
            // Co-ord Sets & Twin Sets
            [
                'keywords' => ['কো-অর্ড', 'কো অর্ড', 'co-ord', 'coord'],
                'slugs' => ['women-coord-sets'],
                'segment' => 'women',
            ],
            [
                'keywords' => ['টুইন সেট', 'টুইন', 'ডুঙ্গারি', 'twin set', 'twin sets', 'twinset'],
                'slugs' => ['girls-twin-sets', 'boys-twin-sets', 'kids-boys-sets'],
                'segment' => 'kids',
            ],
            // Suits & Ethnic Sets
            [
                'keywords' => ['স্যুট', 'সালোয়ার', 'এথনিক সেট', 'এথনিক', 'suit', 'suits', 'salwar', 'ethnic'],
                'slugs' => ['women-suits', 'women-ethnic-sets', 'kids-ethnic', 'girls-ethnic-wear'],
            ],
            // Lingerie & Nightwear
            [
                'keywords' => ['নাইটওয়্যার', 'লঁজারি', 'স্লিপওয়্যার', 'lingerie', 'nightwear', 'sleepwear'],
                'slugs' => ['women-lingerie'],
                'segment' => 'women',
            ],
            // Accessories & Watches
            [
                'keywords' => ['অ্যাক্সেসরিজ', 'ঘড়ি', 'ব্যাগ', 'জুয়েলারি', 'গহনা', 'accessories', 'accessory', 'watch', 'watches', 'jewellery', 'bag', 'handbag'],
                'slugs' => ['women-accessories', 'men-watches'],
            ],
            // Home Decor / Bedsheets / Cushions / Kitchen
            [
                'keywords' => ['বেডশিট', 'চাদর', 'bedsheet', 'bedsheets'],
                'slugs' => ['home-bedsheets'],
                'segment' => 'home',
            ],
            [
                'keywords' => ['কুশন', 'পর্দা', 'cushion', 'cushions', 'curtain'],
                'slugs' => ['home-cushions'],
                'segment' => 'home',
            ],
            [
                'keywords' => ['রান্নাঘর', 'কিচেন', 'ডিনার', 'kitchen'],
                'slugs' => ['home-kitchen'],
                'segment' => 'home',
            ],
            [
                'keywords' => ['হোম ডেকর', 'ডেকর', 'শোপিস', 'decor', 'wall art'],
                'slugs' => ['home-decor'],
                'segment' => 'home',
            ],
        ];

        foreach ($categoryKeywordRules as $rule) {
            if (!empty($rule['exclude'])) {
                foreach ($rule['exclude'] as $ex) {
                    if (mb_strpos($lower, $ex) !== false) {
                        continue 2;
                    }
                }
            }
            foreach ($rule['keywords'] as $kw) {
                if ($lower === $kw || mb_strpos($lower, $kw) !== false) {
                    $categorySlugs = array_values(array_unique(array_merge($categorySlugs, $rule['slugs'])));
                    if (!empty($rule['segment']) && !$segment) {
                        $segment = $rule['segment'];
                    }
                }
            }
        }

        // 2. Direct Segment Voice/Text Command ("ওম্যান / মহিলা / women", "মেন / পুরুষ / men", "কিডস / বাচ্চাদের / kids", "হোম / home")
        $segmentRules = [
            'women' => ['ওম্যান', 'ওমেন', 'উইমেন', 'মহিলা', 'মহিলাদের', 'মেয়েদের', 'লেডিস', 'women', 'woman', 'womens', 'ladies', 'female'],
            'men' => ['মেন', 'মেনস', 'ম্যান', 'পুরুষ', 'পুরুষদের', 'জেন্টস', 'men', 'man', 'mens', 'gents', 'male'],
            'kids' => ['কিডস', 'কিড', 'বাচ্চা', 'বাচ্চাদের', 'শিশু', 'শিশুদের', 'ছোটদের', 'kids', 'kid', 'children', 'baby', 'infant'],
            'home' => ['হোম', 'ঘর সাজানো', 'home'],
        ];

        foreach ($segmentRules as $segKey => $segKeywords) {
            foreach ($segKeywords as $skw) {
                if ($lower === $skw || preg_match('/(^|\s)' . preg_quote($skw, '/') . '($|\s)/u', $lower)) {
                    $segment = $segKey;
                    break 2;
                }
            }
        }

        // If user specifically asked for a segment AND also a category (e.g. "মহিলাদের জুতো" or "women shoes"), narrow category slugs to that segment!
        if ($segment && !empty($categorySlugs)) {
            $filteredSlugs = Category::whereIn('slug', $categorySlugs)->where('segment', $segment)->pluck('slug')->all();
            if (!empty($filteredSlugs)) {
                $categorySlugs = $filteredSlugs;
            }
        }

        return [
            'segment' => $segment,
            'category_slugs' => $categorySlugs,
        ];
    }

    /**
     * Apply Category/Segment Intent OR 1-2+ Character Prefix & Full-Text Search to Eloquent Query
     */
    protected function applySmartSearchToQuery($productsQuery, string $search, array $intent): void
    {
        // Case A: Exact Category Slugs matched (e.g. "শুজ", "বয়েজ", "শাড়ি", "কুর্তি", "টি-শার্ট")
        if (!empty($intent['category_slugs'])) {
            $catIds = Category::whereIn('slug', $intent['category_slugs'])->pluck('id')->all();
            if (!empty($catIds)) {
                $productsQuery->whereIn('category_id', $catIds);
                return;
            }
        }

        // Case B: Pure Segment Search (e.g. "ওম্যান", "কিডস", "মেন", "পুরুষ", "মহিলা", "হোম")
        $lower = mb_strtolower(trim($search), 'UTF-8');
        $pureSegmentWords = [
            'ওম্যান', 'ওমেন', 'উইমেন', 'মহিলা', 'মহিলাদের', 'মেয়েদের', 'লেডিস', 'women', 'woman', 'womens', 'ladies',
            'মেন', 'মেনস', 'ম্যান', 'পুরুষ', 'পুরুষদের', 'জেন্টস', 'men', 'man', 'mens', 'gents',
            'কিডস', 'কিড', 'বাচ্চা', 'বাচ্চাদের', 'শিশু', 'শিশুদের', 'ছোটদের', 'kids', 'kid', 'children', 'baby',
            'হোম', 'ঘর সাজানো', 'home',
        ];
        if (!empty($intent['segment']) && in_array($lower, $pureSegmentWords, true)) {
            $productsQuery->where('segment', $intent['segment']);
            return;
        }

        // Case C: 1-2+ Character Prefix or General Product/Brand/Category Query
        $searchTerms = $this->expandSearchTerms($search);
        $productsQuery->where(function ($q) use ($searchTerms) {
            foreach ($searchTerms as $term) {
                $q->orWhere('title', 'like', "%{$term}%")
                  ->orWhere('brand', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('segment', 'like', "%{$term}%")
                  ->orWhere('colors', 'like', "%{$term}%")
                  ->orWhere('specs', 'like', "%{$term}%")
                  ->orWhereHas('category', function ($cq) use ($term) {
                      $cq->where('name', 'like', "%{$term}%")
                         ->orWhere('slug', 'like', "%{$term}%");
                  });
            }
        });
    }

    /**
     * Expand Bengali voice/text keywords & 1-2 character prefixes into synonyms & English database terms
     */
    protected function expandSearchTerms(string $search): array
    {
        $search = trim($search);
        if ($search === '') {
            return [];
        }

        $terms = [$search];
        $lower = mb_strtolower($search, 'UTF-8');

        // Bengali, Banglish, and 1-2 character prefix mappings to English & Bengali database terms
        $map = [
            'শুজ' => ['footwear', 'shoes', 'জুতো', 'জুতা', 'স্নিকার্স', 'স্যান্ডেল'],
            'সুজ' => ['footwear', 'shoes', 'জুতো', 'জুতা'],
            'শ্যুজ' => ['footwear', 'shoes', 'জুতো'],
            'জুতো' => ['footwear', 'shoes', 'sandals', 'sneakers', 'জুতো', 'শুজ'],
            'জুতা' => ['footwear', 'shoes', 'sandals', 'জুতো', 'শুজ'],
            'ফুটওয়্যার' => ['footwear', 'shoes', 'জুতো'],
            'ফুটওয়্যার' => ['footwear', 'shoes', 'জুতো'],
            'স্যান্ডেল' => ['sandals', 'footwear', 'shoes', 'জুতো'],
            'স্নিকার্স' => ['sneakers', 'shoes', 'footwear', 'জুতো'],
            'ওম্যান' => ['women', 'womens', 'ladies', 'মহিলা'],
            'ওমেন' => ['women', 'womens', 'মহিলা'],
            'উইমেন' => ['women', 'womens', 'মহিলা'],
            'মহিলা' => ['women', 'womens', 'মহিলা'],
            'মহিলাদের' => ['women', 'womens', 'মহিলা'],
            'মেয়েদের' => ['women', 'girls', 'মহিলা', 'মেয়েদের'],
            'লেডিস' => ['women', 'womens', 'ladies', 'মহিলা'],
            'বয়েজ' => ['boys', 'kids-boys', 'ছেলেদের', 'ছেলে'],
            'বয়েজ' => ['boys', 'kids-boys', 'ছেলেদের', 'ছেলে'],
            'বয়' => ['boys', 'ছেলেদের'],
            'ছেলে' => ['boys', 'ছেলেদের'],
            'ছেলেদের' => ['boys', 'ছেলেদের'],
            'গার্লস' => ['girls', 'frocks', 'মেয়েদের'],
            'গার্ল' => ['girls', 'frocks', 'মেয়েদের'],
            'মেয়ে' => ['girls', 'frocks', 'মেয়েদের'],
            'কিডস' => ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'কিড' => ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'বাচ্চাদের' => ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'বাচ্চা' => ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'শিশু' => ['kids', 'infant', 'বাচ্চাদের'],
            'ছোটদের' => ['kids', 'boys', 'girls', 'বাচ্চাদের'],
            'মেন' => ['men', 'mens', 'পুরুষ'],
            'মেনস' => ['men', 'mens', 'পুরুষ'],
            'ম্যান' => ['men', 'mens', 'পুরুষ'],
            'পুরুষ' => ['men', 'mens', 'পুরুষ'],
            'পুরুষদের' => ['men', 'mens', 'পুরুষদের'],
            'জিন্স' => ['jeans', 'denim', 'skinny', 'palazzo', 'bottoms', 'pants', 'জিন্স'],
            'জিনস' => ['jeans', 'denim', 'pants', 'জিন্স'],
            'ডেনিম' => ['denim', 'jeans', 'জিন্স'],
            'প্যান্ট' => ['pants', 'pant', 'trouser', 'trousers', 'palazzo', 'bottoms', 'jeans'],
            'প্যান্টস' => ['pants', 'trousers', 'bottoms', 'jeans'],
            'ট্রাউজার' => ['trouser', 'trousers', 'formal trousers', 'pants', 'ট্রাউজার'],
            'পালাজো' => ['palazzo', 'pants', 'bottoms'],
            'শাড়ি' => ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'শাড়ি'],
            'শাড়ি' => ['saree', 'sarees', 'silk', 'kanjivaram', 'banarasi', 'georgette', 'শাড়ি'],
            'সাড়ি' => ['saree', 'sarees', 'শাড়ি'],
            'সারি' => ['saree', 'sarees', 'শাড়ি'],
            'কুর্তি' => ['kurti', 'kurtas', 'kurta', 'anarkali', 'tunic', 'ethnic', 'কুর্তি'],
            'কুর্তা' => ['kurta', 'kurtas', 'kurti', 'ethnic', 'কুর্তা'],
            'কামিজ' => ['kurti', 'kurta', 'ethnic sets'],
            'পাঞ্জাবি' => ['kurta', 'kurtas', 'পাঞ্জাবি'],
            'শার্ট' => ['shirt', 'shirts', 'casual shirt', 'shackets', 'শার্ট'],
            'সার্ট' => ['shirt', 'shirts', 'শার্ট'],
            'টি শার্ট' => ['t-shirt', 't-shirts', 'tshirt', 'polo', 'tee', 'টি-শার্ট'],
            'টিশার্ট' => ['t-shirt', 't-shirts', 'tshirt', 'টি-শার্ট'],
            'টি-শার্ট' => ['t-shirt', 't-shirts', 'tshirt', 'টি-শার্ট'],
            'পোশাক' => ['dress', 'dresses', 'frocks', 'gown', 'ethnic', 'twin sets', 'পোশাক'],
            'জামা' => ['dress', 'frock', 'shirt', 'kurti'],
            'কাপড়' => ['dress', 'saree', 'kurti', 'shirt'],
            'ড্রেস' => ['dress', 'dresses', 'frocks', 'gown', 'ড্রেস'],
            'ফ্রক' => ['frock', 'frocks', 'dress', 'ফ্রক'],
            'টপ' => ['top', 'tops', 'blouse', 'peplum', 'tunic', 'টপস'],
            'টপস' => ['top', 'tops', 'blouse', 'peplum', 'টপস'],
            'ব্লাউজ' => ['blouse', 'top', 'peplum'],
            'জ্যাকেট' => ['jacket', 'jackets', 'bomber', 'জ্যাকেট'],
            'সোয়েটার' => ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'সোয়েটার' => ['sweater', 'pullovers', 'sweatshirts', 'cardigans'],
            'সোয়েটশার্ট' => ['sweatshirt', 'sweatshirts', 'সোয়েটশার্ট'],
            'হুডি' => ['sweatshirt', 'sweatshirts', 'hoodie'],
            'উইন্টার' => ['winter', 'winterwear', 'sweatshirts', 'jackets', 'শীতকালীন'],
            'শীত' => ['winter', 'winterwear', 'sweatshirts', 'jackets', 'শীতকালীন'],
            'শীতকালীন' => ['winter', 'winterwear', 'sweatshirts', 'jackets', 'শীতকালীন'],
            'শীতের পোশাক' => ['winter', 'winterwear', 'sweatshirts', 'jackets', 'শীতকালীন'],
            'বেডশিট' => ['bedsheets', 'home', 'বেডশিট'],
            'চাদর' => ['bedsheets', 'home', 'বেডশিট'],
            'কুশন' => ['cushions', 'home', 'কুশন'],
            'হোম' => ['home', 'decor', 'kitchen', 'bedsheets', 'হোম ডেকর'],
            'ঘড়ি' => ['watch', 'watches', 'ঘড়ি'],
            'অ্যাক্সেসরিজ' => ['accessories', 'watches', 'অ্যাক্সেসরিজ'],
            'কালো' => ['black', 'কালো'],
            'সাদা' => ['white', 'ivory', 'সাদা'],
            'নীল' => ['blue', 'ice blue', 'navy', 'নীল'],
            'লাল' => ['red', 'maroon', 'লাল'],
            'হলুদ' => ['yellow', 'sunshine', 'হলুদ'],
            'গোলাপি' => ['pink', 'blush', 'গোলাপি'],
            'সবুজ' => ['green', 'olive', 'সবুজ'],
        ];

        $qLen = mb_strlen($lower, 'UTF-8');

        foreach ($map as $key => $synonyms) {
            // Exact or substring match, OR 1-2 character prefix match against dictionary keys!
            if (
                $lower === $key
                || mb_strpos($lower, $key) !== false
                || ($qLen >= 1 && mb_strpos($key, $lower) === 0)
            ) {
                $terms[] = $key;
                foreach ($synonyms as $syn) {
                    $terms[] = $syn;
                }
            }
        }

        // Also add individual words if multi-word query
        $words = preg_split('/[\s,\-\+]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($words as $w) {
            if (mb_strlen($w, 'UTF-8') >= 1) {
                $terms[] = $w;
                foreach ($map as $key => $synonyms) {
                    if ($w === $key || mb_strpos($key, $w) === 0) {
                        $terms[] = $key;
                        foreach ($synonyms as $syn) {
                            $terms[] = $syn;
                        }
                    }
                }
            }
        }

        return array_values(array_unique($terms));
    }

    /**
     * Place Order & store in SQLite database
     */
    public function placeOrder(Request $request)
    {
        $this->ensureDatabaseReady();
        $settings = SiteSetting::getAllKeyed();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:120',
            'pincode' => 'required|string|max:10',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:80',
            'state' => 'required|string|max:80',
            'payment_method' => 'required|string|in:COD,UPI,CARD',
            'coupon_code' => 'nullable|string|max:30',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:10',
            'items.*.size' => 'nullable|string|max:40',
            'items.*.color' => 'nullable|string|max:40',
        ]);

        $subtotalMrp = 0;
        $subtotalSelling = 0;
        $orderItemsPayload = [];

        foreach ($validated['items'] as $itemData) {
            $product = Product::findOrFail($itemData['id']);
            $qty = (int) $itemData['quantity'];
            $subtotalMrp += $product->mrp * $qty;
            $subtotalSelling += $product->price * $qty;

            $orderItemsPayload[] = [
                'product_id' => $product->id,
                'product_title' => $product->title,
                'product_brand' => $product->brand,
                'product_image' => $product->image,
                'size' => $itemData['size'] ?? ($product->sizes[0] ?? 'M'),
                'color' => $itemData['color'] ?? ($product->colors[0] ?? 'Default'),
                'price' => $product->price,
                'mrp' => $product->mrp,
                'quantity' => $qty,
            ];
        }

        $productDiscount = max(0, $subtotalMrp - $subtotalSelling);
        $couponDiscount = 0;
        $appliedCouponCode = null;

        if (!empty($validated['coupon_code'])) {
            $coupon = Coupon::where('code', strtoupper(trim($validated['coupon_code'])))
                ->where('is_active', true)
                ->first();

            if ($coupon && $subtotalSelling >= $coupon->min_order_amount) {
                $appliedCouponCode = $coupon->code;
                if ($coupon->discount_type === 'percent') {
                    $couponDiscount = (int) round(($subtotalSelling * $coupon->discount_value) / 100);
                    if ($coupon->max_discount) {
                        $couponDiscount = min($couponDiscount, $coupon->max_discount);
                    }
                } else {
                    $couponDiscount = $coupon->discount_value;
                }
            }
        }

        $freeThreshold = (int) ($settings['free_shipping_threshold'] ?? 499);
        $baseDelivery = (int) ($settings['delivery_charge'] ?? 49);
        $deliveryCharge = $subtotalSelling >= $freeThreshold ? 0 : $baseDelivery;
        $totalAmount = max(99, $subtotalSelling - $couponDiscount + $deliveryCharge);

        $order = Order::create([
            'order_number' => 'LR-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'pincode' => $validated['pincode'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => $validated['payment_method'] === 'COD' ? 'Pay on Delivery' : 'Paid Online',
            'order_status' => 'Confirmed',
            'subtotal_mrp' => $subtotalMrp,
            'product_discount' => $productDiscount,
            'coupon_discount' => $couponDiscount,
            'coupon_code' => $appliedCouponCode,
            'delivery_charge' => $deliveryCharge,
            'total_amount' => $totalAmount,
        ]);

        foreach ($orderItemsPayload as $payload) {
            $payload['order_id'] = $order->id;
            OrderItem::create($payload);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully on LimeRoad!',
            'order' => $order->load('items'),
        ]);
    }

    /**
     * Create & Publish a User Scrapbook Look into SQLite
     */
    public function createLook(Request $request)
    {
        $this->ensureDatabaseReady();

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'curator_name' => 'required|string|max:60',
            'segment' => 'required|string|in:women,men,kids,home',
            'style_tag' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:300',
            'product_ids' => 'required|array|min:2|max:4',
            'product_ids.*' => 'integer|exists:products,id',
        ]);

        $firstProduct = Product::find($validated['product_ids'][0]);
        $handle = '@' . Str::slug($validated['curator_name'], '_') . '_stylist';

        $look = Look::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . strtolower(Str::random(4)),
            'segment' => $validated['segment'],
            'curator_name' => $validated['curator_name'],
            'curator_handle' => $handle,
            'curator_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
            'cover_image' => $firstProduct ? $firstProduct->image : 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80',
            'style_tag' => $validated['style_tag'] ?: 'Community Scrapbook',
            'description' => $validated['description'] ?: 'Curated outfit look created with LimeRoad Scrapbook studio.',
            'product_ids' => array_map('intval', $validated['product_ids']),
            'likes_count' => 1,
            'shares_count' => 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your Scrapbook Look is now LIVE on LimeRoad Feed! You earned +50 LR Credits!',
            'look' => $look,
            'products' => $look->products,
        ]);
    }

    /**
     * Toggle Product or Look Like count in SQLite
     */
    public function toggleLike(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:product,look',
            'id' => 'required|integer',
            'increment' => 'required|boolean',
        ]);

        $item = $validated['type'] === 'product'
            ? Product::findOrFail($validated['id'])
            : Look::findOrFail($validated['id']);

        $item->likes_count = max(0, $item->likes_count + ($validated['increment'] ? 1 : -1));
        $item->save();

        return response()->json([
            'success' => true,
            'likes_count' => $item->likes_count,
        ]);
    }

    /**
     * Submit Product Review into SQLite
     */
    public function addReview(Request $request, Product $product)
    {
        $validated = $request->validate([
            'reviewer_name' => 'required|string|max:80',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:400',
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'reviewer_name' => $validated['reviewer_name'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'verified_buyer' => true,
        ]);

        $avg = Review::where('product_id', $product->id)->avg('rating');
        $product->rating = round($avg, 1);
        $product->reviews_count = $product->reviews_count + 1;
        $product->save();

        return response()->json([
            'success' => true,
            'review' => $review,
            'new_rating' => $product->rating,
            'reviews_count' => $product->reviews_count,
        ]);
    }

    /**
     * Proxy external image for CORS-safe client sharing and blob creation
     */
    public function imageProxy(Request $request)
    {
        $url = $request->query('url');
        if (!$url) {
            return response('Missing image URL', 400);
        }

        if (str_starts_with($url, '/')) {
            $path = public_path(ltrim($url, '/'));
            if (file_exists($path)) {
                return response()->file($path, [
                    'Access-Control-Allow-Origin' => '*',
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        try {
            $res = Http::timeout(10)->withoutVerifying()->get($url);
            if ($res->successful()) {
                $contentType = $res->header('Content-Type') ?: 'image/jpeg';
                return response($res->body(), 200, [
                    'Content-Type' => $contentType,
                    'Access-Control-Allow-Origin' => '*',
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        } catch (\Throwable $e) {}

        return redirect($url);
    }

    /**
     * Dedicated Product Card View with rich Open Graph tags for WhatsApp sharing
     */
    public function productCard(Product $product)
    {
        return view('limeroad.product_card', compact('product'));
    }

    // =========================================================================
    // ADMIN AUTHENTICATION (Protected by admin12345 / admin123)
    // =========================================================================

    public function adminLoginForm(Request $request)
    {
        if ($request->session()->get('admin_logged_in') === true) {
            return redirect()->route('admin.dashboard');
        }
        $this->ensureDatabaseReady();
        $settings = SiteSetting::getAllKeyed();
        return view('limeroad.admin_login', compact('settings'));
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = trim($request->input('username'));
        $password = (string)$request->input('password');

        if ($username === 'admin12345' && $password === 'admin123') {
            $request->session()->put('admin_logged_in', true);
            $request->session()->put('admin_user', 'admin12345');
            $request->session()->put('admin_login_time', now()->toDateTimeString());
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('status', 'স্বাগতম! আপনি সফলভাবে অ্যাডমিন প্যানেলে লগইন করেছেন।');
        }

        return back()
            ->withErrors(['login' => 'ভুল ইউজারনেম অথবা পাসওয়ার্ড! অনুগ্রহ করে সঠিক ইউজারনেম ও পাসওয়ার্ড দিন।'])
            ->withInput($request->except('password'));
    }

    public function adminLogout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_user', 'admin_login_time']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'সফলভাবে অ্যাডমিন প্যানেল থেকে লগআউট করা হয়েছে।');
    }

    // =========================================================================
    // PREMIUM FULL-FEATURED E-COMMERCE ADMIN DASHBOARD & DYNAMIC CRUD METHODS
    // =========================================================================

    public function admin(Request $request)
    {
        $this->ensureDatabaseReady();

        $settings = SiteSetting::getAllKeyed();
        $products = Product::with('category')->latest()->get();
        $categories = Category::withCount('products')->orderBy('sort_order')->get();
        $banners = Banner::orderBy('sort_order')->get();
        $orders = Order::with('items')->latest()->get();
        $looks = Look::latest()->get();
        $coupons = Coupon::latest()->get();
        $reviews = Review::with('product')->latest()->take(50)->get();

        $totalRevenue = $orders->where('order_status', '!=', 'Cancelled')->sum('total_amount');
        $activeTab = $request->query('tab', 'overview');

        return view('limeroad.admin', compact(
            'settings',
            'products',
            'categories',
            'banners',
            'orders',
            'looks',
            'coupons',
            'reviews',
            'totalRevenue',
            'activeTab'
        ));
    }

    /**
     * Update Website CMS Appearance & Global Settings
     */
    public function adminUpdateSettings(Request $request)
    {
        $fields = [
            'site_name', 'site_sub_badge', 'site_tagline',
            'primary_color', 'accent_color', 'bg_color',
            'promo_bar_enabled', 'promo_bar_text', 'promo_bar_code',
            'free_shipping_threshold', 'delivery_charge',
            'support_phone', 'support_email', 'whatsapp_number',
            'footer_about', 'copyright_text',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                SiteSetting::setKey($field, (string) $request->input($field));
            }
        }
        if (!$request->has('promo_bar_enabled')) {
            SiteSetting::setKey('promo_bar_enabled', '0');
        }

        return redirect()->route('admin.dashboard', ['tab' => 'settings'])
            ->with('status', 'Website Appearance & Global CMS Settings updated successfully!');
    }

    /**
     * Helper to process file upload or fallback to input URL
     */
    private function handleUploadedImage(Request $request, string $fileKey, string $urlKey, string $subfolder, string $default = ''): string
    {
        if ($request->hasFile($fileKey) && $request->file($fileKey)->isValid()) {
            $file = $request->file($fileKey);
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destDir = public_path("uploads/{$subfolder}");
            if (!file_exists($destDir)) {
                @mkdir($destDir, 0777, true);
            }
            $file->move($destDir, $filename);
            return "/uploads/{$subfolder}/{$filename}";
        }

        $url = trim((string) $request->input($urlKey, ''));
        return !empty($url) ? $url : $default;
    }

    /**
     * Helper to process multiple gallery file uploads
     */
    private function handleUploadedGallery(Request $request, string $mainImage, ?array $existingGallery = null): array
    {
        $gallery = $existingGallery && count($existingGallery) > 0 ? $existingGallery : [$mainImage];
        if ($request->hasFile('gallery_files')) {
            $destDir = public_path('uploads/products');
            if (!file_exists($destDir)) {
                @mkdir($destDir, 0777, true);
            }
            foreach ($request->file('gallery_files') as $file) {
                if ($file && $file->isValid()) {
                    $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                    $file->move($destDir, $filename);
                    $gallery[] = "/uploads/products/{$filename}";
                }
            }
        }
        return array_values(array_unique(array_filter($gallery)));
    }

    // --- BANNERS CRUD ---
    public function adminStoreBanner(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'subtitle' => 'nullable|string|max:255',
            'segment' => 'required|in:all,women,men,kids,home',
            'image' => 'nullable|string|max:500',
            'cta_text' => 'nullable|string|max:50',
            'link_category' => 'nullable|string|max:100',
            'offer_tag' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer',
        ]);

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'banners', 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1200&q=80');

        Banner::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? '',
            'segment' => $validated['segment'],
            'image' => $image,
            'cta_text' => ($validated['cta_text'] ?? null) ?: 'SHOP NOW',
            'link_category' => ($validated['link_category'] ?? null) ?: null,
            'offer_tag' => ($validated['offer_tag'] ?? null) ?: 'SPECIAL OFFER',
            'sort_order' => $validated['sort_order'] ?? 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'banners'])
            ->with('status', 'New Hero Banner created successfully!');
    }

    public function adminUpdateBanner(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'subtitle' => 'nullable|string|max:255',
            'segment' => 'required|in:all,women,men,kids,home',
            'image' => 'nullable|string|max:500',
            'cta_text' => 'nullable|string|max:50',
            'link_category' => 'nullable|string|max:100',
            'offer_tag' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer',
        ]);

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'banners', $banner->image);

        $banner->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? '',
            'segment' => $validated['segment'],
            'image' => $image,
            'cta_text' => ($validated['cta_text'] ?? null) ?: 'SHOP NOW',
            'link_category' => ($validated['link_category'] ?? null) ?: null,
            'offer_tag' => $validated['offer_tag'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $banner->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'banners'])
            ->with('status', "Banner '{$banner->title}' updated!");
    }

    public function adminDeleteBanner(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'banners'])
            ->with('status', 'Banner deleted from SQLite!');
    }

    // --- CATEGORIES CRUD ---
    public function adminStoreCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'segment' => 'required|in:women,men,kids,home',
            'image' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:30',
            'sort_order' => 'nullable|integer',
        ]);

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'categories', 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=300&q=80');
        $slug = Str::slug($validated['segment'] . '-' . $validated['name']) . '-' . strtolower(Str::random(3));

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'segment' => $validated['segment'],
            'image' => $image,
            'badge' => ($validated['badge'] ?? null) ?: null,
            'sort_order' => $validated['sort_order'] ?? 10,
            'is_featured' => true,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'categories'])
            ->with('status', "Category '{$validated['name']}' added!");
    }

    public function adminUpdateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'segment' => 'required|in:women,men,kids,home',
            'image' => 'nullable|string|max:500',
            'badge' => 'nullable|string|max:30',
            'sort_order' => 'nullable|integer',
        ]);

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'categories', $category->image);

        $category->update([
            'name' => $validated['name'],
            'segment' => $validated['segment'],
            'image' => $image,
            'badge' => ($validated['badge'] ?? null) ?: null,
            'sort_order' => $validated['sort_order'] ?? $category->sort_order,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'categories'])
            ->with('status', "Category '{$category->name}' updated!");
    }

    public function adminDeleteCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'categories'])
            ->with('status', 'Category and associated items deleted!');
    }

    // --- PRODUCTS CRUD ---
    public function adminStoreProduct(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'brand' => 'required|string|max:80',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:49',
            'mrp' => 'required|integer|min:99',
            'image' => 'nullable|string|max:500',
            'sizes_csv' => 'nullable|string|max:200',
            'colors_csv' => 'nullable|string|max:200',
            'fabric' => 'nullable|string|max:120',
            'stock' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:30',
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $mrp = max($validated['mrp'], $validated['price']);
        $discount = $mrp > 0 ? (int) round((($mrp - $validated['price']) / $mrp) * 100) : 0;

        $sizes = !empty($validated['sizes_csv'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['sizes_csv']))))
            : ['S', 'M', 'L', 'XL', 'XXL'];

        $colors = !empty($validated['colors_csv'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['colors_csv']))))
            : ['Default'];

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'products', 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80');
        $gallery = $this->handleUploadedGallery($request, $image);

        Product::create([
            'category_id' => $category->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . strtolower(Str::random(4)),
            'brand' => $validated['brand'],
            'segment' => $category->segment,
            'price' => $validated['price'],
            'mrp' => $mrp,
            'discount_percent' => $discount,
            'image' => $image,
            'gallery' => $gallery,
            'sizes' => $sizes,
            'colors' => $colors,
            'specs' => ['Fabric' => ($validated['fabric'] ?? null) ?: 'Premium Quality', 'Origin' => 'India'],
            'description' => ($validated['description'] ?? null) ?: 'Authentic LimeRoad curated product.',
            'stock' => $validated['stock'] ?? 50,
            'badge' => ($validated['badge'] ?? null) ?: 'NEW',
            'is_trending' => $request->boolean('is_trending', true),
            'cod_available' => $request->boolean('cod_available', true),
            'free_delivery' => $request->boolean('free_delivery', true),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'products'])
            ->with('status', "Product '{$validated['title']}' added to SQLite catalog!");
    }

    public function adminUpdateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'brand' => 'required|string|max:80',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|integer|min:49',
            'mrp' => 'required|integer|min:99',
            'image' => 'nullable|string|max:500',
            'sizes_csv' => 'nullable|string|max:200',
            'colors_csv' => 'nullable|string|max:200',
            'stock' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:30',
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $mrp = max($validated['mrp'], $validated['price']);
        $discount = $mrp > 0 ? (int) round((($mrp - $validated['price']) / $mrp) * 100) : 0;

        $sizes = !empty($validated['sizes_csv'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['sizes_csv']))))
            : ($product->sizes ?? ['S', 'M', 'L', 'XL']);

        $colors = !empty($validated['colors_csv'])
            ? array_values(array_filter(array_map('trim', explode(',', $validated['colors_csv']))))
            : ($product->colors ?? ['Default']);

        $image = $this->handleUploadedImage($request, 'image_file', 'image', 'products', $product->image);
        $gallery = $this->handleUploadedGallery($request, $image, $product->gallery);

        $product->update([
            'category_id' => $category->id,
            'title' => $validated['title'],
            'brand' => $validated['brand'],
            'segment' => $category->segment,
            'price' => $validated['price'],
            'mrp' => $mrp,
            'discount_percent' => $discount,
            'image' => $image,
            'gallery' => $gallery,
            'sizes' => $sizes,
            'colors' => $colors,
            'stock' => $validated['stock'] ?? $product->stock,
            'badge' => ($validated['badge'] ?? null) ?: null,
            'description' => $validated['description'] ?? $product->description,
            'is_trending' => $request->boolean('is_trending', false),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'products'])
            ->with('status', "Product '{$product->title}' updated!");
    }

    public function adminDeleteProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'products'])
            ->with('status', 'Product deleted from catalog!');
    }

    // --- SCRAPBOOK LOOKS CRUD ---
    public function adminStoreLook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'curator_name' => 'required|string|max:80',
            'segment' => 'required|in:women,men,kids,home',
            'style_tag' => 'nullable|string|max:60',
            'cover_image' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:400',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'integer|exists:products,id',
        ]);

        $firstProd = Product::find($validated['product_ids'][0]);
        $coverImage = $this->handleUploadedImage($request, 'cover_image_file', 'cover_image', 'looks', ($firstProd?->image ?? ''));

        Look::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . strtolower(Str::random(4)),
            'segment' => $validated['segment'],
            'curator_name' => $validated['curator_name'],
            'curator_handle' => '@' . Str::slug($validated['curator_name'], '_'),
            'curator_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80',
            'cover_image' => $coverImage,
            'style_tag' => ($validated['style_tag'] ?? null) ?: 'Featured Scrapbook',
            'description' => ($validated['description'] ?? null) ?: 'Curated LimeRoad Scrapbook Look.',
            'product_ids' => array_map('intval', $validated['product_ids']),
            'likes_count' => 120,
            'shares_count' => 25,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'looks'])
            ->with('status', 'New Scrapbook Look published!');
    }

    public function adminUpdateLook(Request $request, Look $look)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:140',
            'curator_name' => 'required|string|max:80',
            'segment' => 'required|in:women,men,kids,home',
            'style_tag' => 'nullable|string|max:60',
            'cover_image' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:400',
            'product_ids' => 'nullable|array',
        ]);

        $coverImage = $this->handleUploadedImage($request, 'cover_image_file', 'cover_image', 'looks', $look->cover_image);

        $look->update([
            'title' => $validated['title'],
            'curator_name' => $validated['curator_name'],
            'segment' => $validated['segment'],
            'style_tag' => $validated['style_tag'] ?: 'Featured Scrapbook',
            'cover_image' => $coverImage,
            'description' => $validated['description'],
            'product_ids' => !empty($validated['product_ids']) ? array_map('intval', $validated['product_ids']) : $look->product_ids,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'looks'])
            ->with('status', "Scrapbook Look '{$look->title}' updated!");
    }

    public function adminDeleteLook(Look $look)
    {
        $look->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'looks'])
            ->with('status', 'Scrapbook Look deleted!');
    }

    // --- COUPONS CRUD ---
    public function adminStoreCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30',
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:200',
            'discount_type' => 'required|in:flat,percent',
            'discount_value' => 'required|integer|min:1',
            'min_order_amount' => 'required|integer|min:0',
            'max_discount' => 'nullable|integer|min:1',
        ]);

        Coupon::updateOrCreate(
            ['code' => strtoupper(trim($validated['code']))],
            [
                'title' => $validated['title'],
                'description' => ($validated['description'] ?? null) ?: $validated['title'],
                'discount_type' => $validated['discount_type'],
                'discount_value' => $validated['discount_value'],
                'min_order_amount' => $validated['min_order_amount'],
                'max_discount' => ($validated['max_discount'] ?? null) ?: null,
                'is_active' => $request->boolean('is_active', true),
            ]
        );

        return redirect()->route('admin.dashboard', ['tab' => 'coupons'])
            ->with('status', "Coupon '{$validated['code']}' saved!");
    }

    public function adminDeleteCoupon(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'coupons'])
            ->with('status', 'Coupon deleted!');
    }

    // --- ORDERS & REVIEWS MANAGEMENT ---
    public function adminUpdateOrder(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:Confirmed,Packed,Shipped,Out for Delivery,Delivered,Cancelled',
            'payment_status' => 'nullable|string|max:40',
        ]);

        $order->update([
            'order_status' => $request->order_status,
            'payment_status' => $request->payment_status ?: $order->payment_status,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'orders'])
            ->with('status', "Order {$order->order_number} updated to {$request->order_status}!");
    }

    public function adminDeleteOrder(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'orders'])
            ->with('status', 'Order deleted!');
    }

    public function adminDeleteReview(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.dashboard', ['tab' => 'reviews'])
            ->with('status', 'Review deleted!');
    }
}
