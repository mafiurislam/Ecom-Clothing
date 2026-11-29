<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['site_name'] ?? 'LIMEROAD' }} Control Center — Full E-Commerce & CMS Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Oswald:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-pink: #D3145A;
            --brand-lime: #99CC33;
            --sidebar-bg: #0F172A;
            --sidebar-hover: #1E293B;
            --bg-main: #F1F5F9;
            --card-bg: #FFFFFF;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --border: #E2E8F0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* =====================================================
           LEFT SLIDE / FIXED NAVIGATION SIDEBAR
           ===================================================== */
        .admin-sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0F172A 0%, #1E1B4B 100%);
            color: #F8FAFC;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 200;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.25);
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 20px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sb-logo {
            font-family: 'Oswald', sans-serif;
            font-size: 24px;
            letter-spacing: 1.5px;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .sb-logo span.pink { color: #FF2E7E; }
        .sb-badge {
            background: linear-gradient(135deg, #D3145A 0%, #FF6B6B 100%);
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 4px;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .menu-section-label {
            font-size: 10.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94A3B8;
            padding: 10px 12px 4px;
        }
        .menu-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: #CBD5E1;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.18s ease;
            text-align: left;
        }
        .menu-btn-left {
            display: flex;
            align-items: center;
            gap: 11px;
        }
        .menu-icon {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: rgba(255,255,255,0.07);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }
        .menu-btn:hover {
            background: rgba(255,255,255,0.08);
            color: #FFFFFF;
            transform: translateX(3px);
        }
        .menu-btn.active {
            background: linear-gradient(135deg, #D3145A 0%, #EC4899 100%);
            color: #FFFFFF;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(211, 20, 90, 0.45);
        }
        .menu-btn.active .menu-icon {
            background: rgba(255,255,255,0.22);
        }
        .menu-count {
            background: rgba(255,255,255,0.14);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .view-store-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: #fff;
            text-decoration: none;
            padding: 11px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
        }

        /* =====================================================
           MAIN ADMIN WORKSPACE AREA
           ===================================================== */
        .admin-main {
            flex: 1;
            margin-left: 270px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            height: 68px;
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-title h2 {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-dark);
        }
        .topbar-title p {
            font-size: 12px;
            color: var(--text-muted);
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-content {
            padding: 24px 28px 60px;
        }

        /* Tab Panels */
        .admin-panel {
            display: none;
            animation: fadeIn 0.2s ease;
        }
        .admin-panel.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Colorful Gradient KPI Stat Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .kpi-card {
            border-radius: 14px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            cursor: pointer;
            transition: transform 0.18s;
        }
        .kpi-card:hover { transform: translateY(-3px); }
        .kpi-card.pink { background: linear-gradient(135deg, #D3145A 0%, #FF4B2B 100%); }
        .kpi-card.purple { background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%); }
        .kpi-card.emerald { background: linear-gradient(135deg, #10B981 0%, #059669 100%); }
        .kpi-card.amber { background: linear-gradient(135deg, #F59E0B 0%, #EA580C 100%); }
        .kpi-card.blue { background: linear-gradient(135deg, #0EA5E9 0%, #2563EB 100%); }
        .kpi-card .kpi-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            opacity: 0.9;
        }
        .kpi-card .kpi-val {
            font-size: 30px;
            font-weight: 900;
            margin: 6px 0 4px;
        }
        .kpi-card .kpi-sub {
            font-size: 11.5px;
            opacity: 0.88;
        }

        /* Cards & Tables */
        .card {
            background: #FFFFFF;
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 10px;
        }
        .card-header h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1.65fr;
            gap: 22px;
            align-items: start;
        }
        .grid-equal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 1024px) {
            .grid-2, .grid-equal { grid-template-columns: 1fr; }
            .admin-sidebar {
                transform: translateX(-100%);
                z-index: 999;
                width: 290px;
            }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-mobile-toggle { display: flex !important; }
            .sidebar-close-btn { display: flex !important; }
            .admin-topbar { padding: 0 16px; height: 62px; }
            .admin-content { padding: 16px 12px 40px; }
            .hide-mobile { display: none !important; }
            .topbar-title h2 { font-size: 14.5px; }
            .topbar-title p { display: none; }
        }

        .admin-mobile-toggle {
            display: none;
            background: #F1F5F9;
            border: 1px solid #CBD5E1;
            color: #0F172A;
            width: 40px;
            height: 40px;
            border-radius: 9px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .sidebar-close-btn {
            display: none;
            background: rgba(255,255,255,0.12);
            border: none;
            color: #fff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 16px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .admin-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 990;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease;
            backdrop-filter: blur(2px);
        }
        .admin-backdrop.active {
            opacity: 1;
            pointer-events: auto;
        }
        .btn-logout {
            background: #FEE2E2;
            color: #DC2626;
            border: 1px solid #FCA5A5;
        }
        .btn-logout:hover {
            background: #FCA5A5;
            color: #991B1B;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Forms */
        .form-group { margin-bottom: 13px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 13px;
            color: #0F172A;
            outline: none;
            transition: 0.15s;
        }
        .form-control:focus {
            border-color: var(--brand-pink);
            box-shadow: 0 0 0 3px rgba(211, 20, 90, 0.12);
        }

        .btn {
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
            transition: 0.15s;
        }
        .btn-pink {
            background: linear-gradient(135deg, #D3145A 0%, #EC4899 100%);
            color: #fff;
            box-shadow: 0 3px 10px rgba(211, 20, 90, 0.3);
        }
        .btn-dark { background: #0F172A; color: #fff; }
        .btn-edit { background: #EFF6FF; color: #2563EB; padding: 6px 11px; font-size: 12px; }
        .btn-danger { background: #FEF2F2; color: #DC2626; padding: 6px 11px; font-size: 12px; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        th {
            background: #F8FAFC;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 0.4px;
        }
        tr:hover td { background: #FAFAFA; }

        .status-pill {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-block;
        }
        .status-pill.green { background: #DCFCE7; color: #15803D; }
        .status-pill.blue { background: #DBEAFE; color: #1D4ED8; }
        .status-pill.amber { background: #FEF3C7; color: #B45309; }
        .status-pill.red { background: #FEE2E2; color: #B91C1C; }

        .alert-toast {
            background: linear-gradient(135deg, #059669 0%, #10B981 100%);
            color: #fff;
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }

        /* Edit Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            z-index: 500;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            backdrop-filter: blur(3px);
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background: #fff;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

    <!-- =====================================================
         LEFT SLIDE MENU SIDEBAR
         ===================================================== -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ asset('images/logo.png') }}" alt="MDX" style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid #D4AF37;box-shadow:0 2px 8px rgba(212,175,55,0.3);">
                <div>
                    <div style="font-size:16px;font-weight:900;letter-spacing:0.5px;color:#fff;">MDX <span style="color:#D4AF37;">FASHION</span></div>
                    <div style="font-size:10.5px;color:#94A3B8;font-weight:700;">অ্যাডমিন কন্ট্রোল সেন্টার</div>
                </div>
            </div>
            <button type="button" class="sidebar-close-btn" onclick="closeAdminSidebar()" aria-label="মেনু বন্ধ করুন">✕</button>
        </div>

        <div class="sidebar-menu">
            <div class="menu-section-label">ড্যাশবোর্ড ও রিপোর্ট</div>
            <button type="button" class="menu-btn {{ $activeTab === 'overview' ? 'active' : '' }}" onclick="switchTab('overview', this)">
                <span class="menu-btn-left"><span class="menu-icon">📊</span><span>ড্যাশবোর্ড ওভারভিউ</span></span>
            </button>

            <div class="menu-section-label">অর্ডার ও সেলস</div>
            <button type="button" class="menu-btn {{ $activeTab === 'orders' ? 'active' : '' }}" onclick="switchTab('orders', this)">
                <span class="menu-btn-left"><span class="menu-icon">📦</span><span>অর্ডার ম্যানেজমেন্ট</span></span>
                <span class="menu-count">{{ $orders->count() }}</span>
            </button>

            <div class="menu-section-label">প্রোডাক্ট ও ক্যাটালগ CRUD</div>
            <button type="button" class="menu-btn {{ $activeTab === 'products' ? 'active' : '' }}" onclick="switchTab('products', this)">
                <span class="menu-btn-left"><span class="menu-icon">🛍️</span><span>প্রোডাক্ট ও ইনভেন্টরি</span></span>
                <span class="menu-count">{{ $products->count() }}</span>
            </button>
            <button type="button" class="menu-btn {{ $activeTab === 'categories' ? 'active' : '' }}" onclick="switchTab('categories', this)">
                <span class="menu-btn-left"><span class="menu-icon">🗂️</span><span>ক্যাটাগরি সমূহ</span></span>
                <span class="menu-count">{{ $categories->count() }}</span>
            </button>
            <button type="button" class="menu-btn {{ $activeTab === 'banners' ? 'active' : '' }}" onclick="switchTab('banners', this)">
                <span class="menu-btn-left"><span class="menu-icon">🖼️</span><span>হিরো ব্যানার ও স্লাইডার</span></span>
                <span class="menu-count">{{ $banners->count() }}</span>
            </button>
            <button type="button" class="menu-btn {{ $activeTab === 'looks' ? 'active' : '' }}" onclick="switchTab('looks', this)">
                <span class="menu-btn-left"><span class="menu-icon">✨</span><span>স্ক্র্যাপবুক লুকস</span></span>
                <span class="menu-count">{{ $looks->count() }}</span>
            </button>

            <div class="menu-section-label">মার্কেটিং ও গ্রাহক</div>
            <button type="button" class="menu-btn {{ $activeTab === 'coupons' ? 'active' : '' }}" onclick="switchTab('coupons', this)">
                <span class="menu-btn-left"><span class="menu-icon">🎟️</span><span>কুপন ও স্পেশাল ছাড়</span></span>
                <span class="menu-count">{{ $coupons->count() }}</span>
            </button>
            <button type="button" class="menu-btn {{ $activeTab === 'reviews' ? 'active' : '' }}" onclick="switchTab('reviews', this)">
                <span class="menu-btn-left"><span class="menu-icon">⭐</span><span>কাস্টমার রিভিউ</span></span>
                <span class="menu-count">{{ $reviews->count() }}</span>
            </button>

            <div class="menu-section-label">সাইট কনফিগারেশন</div>
            <button type="button" class="menu-btn {{ $activeTab === 'settings' ? 'active' : '' }}" onclick="switchTab('settings', this)">
                <span class="menu-btn-left"><span class="menu-icon">🎨</span><span>ওয়েবসাইট ও CMS সেটিংস</span></span>
            </button>
        </div>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" class="view-store-btn" style="margin-bottom:8px;">
                🌐 মূল ওয়েবসাইট দেখুন ↗
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে অ্যাডমিন প্যানেল থেকে লগআউট করতে চান?')">
                @csrf
                <button type="submit" style="width:100%;border:1px solid rgba(239,68,68,0.4);background:rgba(239,68,68,0.18);color:#FCA5A5;padding:10px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:0.2s;">
                    🚪 অ্যাডমিন লগআউট
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Sidebar Dimmer Backdrop -->
    <div class="admin-backdrop" id="adminBackdrop" onclick="closeAdminSidebar()"></div>

    <!-- =====================================================
         MAIN CONTENT AREA
         ===================================================== -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;">
                <button type="button" class="admin-mobile-toggle" onclick="toggleAdminSidebar()" aria-label="মেনু খুলুন">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div class="topbar-title">
                    <h2 id="topbarHeading">📊 MDX Fashion কন্ট্রোল সেন্টার</h2>
                    <p>ফুল ডায়নামিক ম্যানেজমেন্ট • SQLite ডাটাবেস • ইনস্ট্যান্ট লাইভ সিঙ্ক</p>
                </div>
            </div>
            <div class="topbar-actions">
                <button type="button" class="btn btn-pink hide-mobile" onclick="switchTab('products')">+ প্রোডাক্ট যোগ</button>
                <button type="button" class="btn btn-dark hide-mobile" onclick="switchTab('banners')">+ ব্যানার যোগ</button>
                <a href="{{ route('home') }}" target="_blank" class="btn" style="background:#F1F5F9;color:#0F172A;font-weight:700;">🌐 <span class="hide-mobile">লাইভ সাইট</span></a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে অ্যাডমিন প্যানেল থেকে লগআউট করতে চান?')">
                    @csrf
                    <button type="submit" class="btn btn-logout" title="লগআউট">
                        <span>🚪</span> <span class="hide-mobile">লগআউট</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="admin-content">
            @if(session('status'))
                <div class="alert-toast">
                    <span>✅ {{ session('status') }}</span>
                    <span style="cursor:pointer;" onclick="this.parentElement.remove()">✕</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-toast" style="background:#DC2626;">
                    <span>⚠️ {{ $errors->first() }}</span>
                </div>
            @endif

            <!-- =====================================================
                 TAB 1: DASHBOARD OVERVIEW & ANALYTICS
                 ===================================================== -->
            <section id="tab-overview" class="admin-panel {{ $activeTab === 'overview' ? 'active' : '' }}">
                <div class="kpi-grid">
                    <div class="kpi-card pink" onclick="switchTab('orders')">
                        <div class="kpi-label">Total Revenue</div>
                        <div class="kpi-val">₹{{ number_format($totalRevenue) }}</div>
                        <div class="kpi-sub">{{ $orders->count() }} Total Orders Placed</div>
                    </div>
                    <div class="kpi-card purple" onclick="switchTab('products')">
                        <div class="kpi-label">Catalog Products</div>
                        <div class="kpi-val">{{ $products->count() }}</div>
                        <div class="kpi-sub">Across {{ $categories->count() }} Active Categories</div>
                    </div>
                    <div class="kpi-card emerald" onclick="switchTab('looks')">
                        <div class="kpi-label">Scrapbook Looks</div>
                        <div class="kpi-val">{{ $looks->count() }}</div>
                        <div class="kpi-sub">{{ number_format($looks->sum('likes_count')) }} Community Likes</div>
                    </div>
                    <div class="kpi-card amber" onclick="switchTab('banners')">
                        <div class="kpi-label">Hero Banners & Coupons</div>
                        <div class="kpi-val">{{ $banners->count() }} / {{ $coupons->count() }}</div>
                        <div class="kpi-sub">Active Promotional Campaigns</div>
                    </div>
                </div>

                <!-- Quick Shortcut Tiles -->
                <div class="card">
                    <div class="card-header">
                        <h3>⚡ Quick Store Customization Shortcuts</h3>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
                        <button type="button" class="btn" style="background:#FFF0F5;color:#D3145A;padding:14px;border:1px solid #FBCFE8;" onclick="switchTab('settings')">🎨 Customize Logo, Colors & Footer</button>
                        <button type="button" class="btn" style="background:#EFF6FF;color:#1D4ED8;padding:14px;border:1px solid #BFDBFE;" onclick="switchTab('banners')">🖼️ Manage Hero Sliders</button>
                        <button type="button" class="btn" style="background:#ECFDF5;color:#047857;padding:14px;border:1px solid #A7F3D0;" onclick="switchTab('categories')">🗂️ Manage Categories & Badges</button>
                        <button type="button" class="btn" style="background:#FEF3C7;color:#B45309;padding:14px;border:1px solid #FDE68A;" onclick="switchTab('products')">🛍️ Add / Edit Products</button>
                        <button type="button" class="btn" style="background:#F3E8FF;color:#6D28D9;padding:14px;border:1px solid #DDD6FE;" onclick="switchTab('orders')">📦 Process Customer Orders</button>
                    </div>
                </div>

                <div class="grid-equal">
                    <!-- Recent Orders Preview -->
                    <div class="card">
                        <div class="card-header">
                            <h3>📦 Latest Customer Orders</h3>
                            <button type="button" class="btn btn-edit" onclick="switchTab('orders')">View All →</button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders->take(6) as $ord)
                                    <tr>
                                        <td><b>{{ $ord->order_number }}</b></td>
                                        <td>{{ $ord->customer_name }}<br><span style="font-size:11px;color:#64748B;">{{ $ord->city }}</span></td>
                                        <td><b>₹{{ number_format($ord->total_amount) }}</b></td>
                                        <td><span class="status-pill green">{{ $ord->order_status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Segment Distribution Breakdown -->
                    <div class="card">
                        <div class="card-header">
                            <h3>📈 Catalog Distribution by Segment</h3>
                        </div>
                        @foreach(['women' => ['label' => '👩 Women Fashion', 'color' => '#D3145A'], 'men' => ['label' => '👨 Men Fashion', 'color' => '#2563EB'], 'kids' => ['label' => '🧒 Kids Wear', 'color' => '#F59E0B'], 'home' => ['label' => '🏠 Home & Living', 'color' => '#10B981']] as $segKey => $meta)
                            @php
                                $segCount = $products->where('segment', $segKey)->count();
                                $pct = $products->count() > 0 ? round(($segCount / $products->count()) * 100) : 0;
                            @endphp
                            <div style="margin-bottom:14px;">
                                <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:700;margin-bottom:5px;">
                                    <span>{{ $meta['label'] }}</span>
                                    <span>{{ $segCount }} Products ({{ $pct }}%)</span>
                                </div>
                                <div style="height:10px;background:#F1F5F9;border-radius:6px;overflow:hidden;">
                                    <div style="width:{{ $pct }}%;height:100%;background:{{ $meta['color'] }};border-radius:6px;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 2: WEBSITE APPEARANCE & CMS SETTINGS
                 ===================================================== -->
            <section id="tab-settings" class="admin-panel {{ $activeTab === 'settings' ? 'active' : '' }}">
                <div class="card">
                    <div class="card-header">
                        <h3>🎨 Website Branding, Colors, Header Announcement & Footer CMS</h3>
                    </div>
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        <div class="grid-equal">
                            <div>
                                <div class="form-group">
                                    <label class="form-label">Brand / Store Logo Name</label>
                                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'LIMEROAD' }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Partner Badge Text (Next to Logo)</label>
                                    <input type="text" name="site_sub_badge" class="form-control" value="{{ $settings['site_sub_badge'] ?? 'by V-Mart' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Website SEO Title / Tagline</label>
                                    <input type="text" name="site_tagline" class="form-control" value="{{ $settings['site_tagline'] ?? '' }}">
                                </div>
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
                                    <div class="form-group">
                                        <label class="form-label">Primary Brand Color</label>
                                        <input type="color" name="primary_color" class="form-control" style="height:42px;padding:4px;" value="{{ $settings['primary_color'] ?? '#D3145A' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Accent Lime Color</label>
                                        <input type="color" name="accent_color" class="form-control" style="height:42px;padding:4px;" value="{{ $settings['accent_color'] ?? '#99CC33' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Page Background</label>
                                        <input type="color" name="bg_color" class="form-control" style="height:42px;padding:4px;" value="{{ $settings['bg_color'] ?? '#EEEEEE' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">
                                        <input type="checkbox" name="promo_bar_enabled" value="1" {{ ($settings['promo_bar_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                                        Show Top Promotional Announcement Strip
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Top Promo Bar Message</label>
                                    <input type="text" name="promo_bar_text" class="form-control" value="{{ $settings['promo_bar_text'] ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Featured Promo Bar Coupon Code</label>
                                    <input type="text" name="promo_bar_code" class="form-control" value="{{ $settings['promo_bar_code'] ?? 'LRNEW200' }}">
                                </div>
                            </div>

                            <div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                                    <div class="form-group">
                                        <label class="form-label">Free Shipping Threshold (₹)</label>
                                        <input type="number" name="free_shipping_threshold" class="form-control" value="{{ $settings['free_shipping_threshold'] ?? '499' }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Standard Delivery Charge (₹)</label>
                                        <input type="number" name="delivery_charge" class="form-control" value="{{ $settings['delivery_charge'] ?? '49' }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Customer Care Phone</label>
                                    <input type="text" name="support_phone" class="form-control" value="{{ $settings['support_phone'] ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Customer Support Email</label>
                                    <input type="text" name="support_email" class="form-control" value="{{ $settings['support_email'] ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Footer About Brand Description</label>
                                    <textarea name="footer_about" class="form-control" rows="3">{{ $settings['footer_about'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Footer Copyright Text</label>
                                    <input type="text" name="copyright_text" class="form-control" value="{{ $settings['copyright_text'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-pink" style="margin-top:10px;">💾 Save All Website Appearance & CMS Settings</button>
                    </form>
                </div>
            </section>

            <!-- =====================================================
                 TAB 3: HERO BANNERS MANAGER (FULL CRUD)
                 ===================================================== -->
            <section id="tab-banners" class="admin-panel {{ $activeTab === 'banners' ? 'active' : '' }}">
                <div class="grid-2">
                    <div class="card">
                        <div class="card-header">
                            <h3>+ Add New Hero Banner</h3>
                        </div>
                        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Banner Headline *</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. BUY 1 GET 1 FREE FESTIVE SALE" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Subtitle / Description</label>
                                <input type="text" name="subtitle" class="form-control" placeholder="e.g. 50,000+ Styles • Extra ₹200 Off">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Target Segment</label>
                                    <select name="segment" class="form-control">
                                        <option value="all">All Segments</option>
                                        <option value="women">Women</option>
                                        <option value="men">Men</option>
                                        <option value="kids">Kids</option>
                                        <option value="home">Home</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Highlight Offer Tag</label>
                                    <input type="text" name="offer_tag" class="form-control" placeholder="FLAT 70% OFF">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Banner Image: Upload File OR enter URL</label>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">📁 Upload from PC</label>
                                        <input type="file" name="image_file" accept="image/*" class="form-control" style="padding:7px;">
                                    </div>
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">🌐 Or Image URL</label>
                                        <input type="text" name="image" class="form-control" value="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80">
                                    </div>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" name="cta_text" class="form-control" value="SHOP NOW">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Target Category Slug</label>
                                    <select name="link_category" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $c)
                                            <option value="{{ $c->slug }}">{{ $c->name }} ({{ $c->segment }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pink" style="width:100%;">+ Publish Banner to Storefront</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>🖼️ Active Hero Banners ({{ $banners->count() }})</h3>
                        </div>
                        @foreach($banners as $b)
                            <div style="display:flex;gap:14px;padding:12px;border:1px solid var(--border);border-radius:10px;margin-bottom:12px;align-items:center;">
                                <img src="{{ $b->image }}" alt="" style="width:130px;height:76px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                                <div style="flex:1;">
                                    <span class="status-pill blue">{{ strtoupper($b->segment) }}</span>
                                    @if($b->offer_tag)
                                        <span class="status-pill amber">{{ $b->offer_tag }}</span>
                                    @endif
                                    <h4 style="font-size:14.5px;margin-top:4px;">{{ $b->title }}</h4>
                                    <p style="font-size:12px;color:#64748B;">{{ $b->subtitle }}</p>
                                </div>
                                <div style="display:flex;flex-direction:column;gap:6px;">
                                    <button type="button" class="btn btn-edit" onclick='openEditBanner(@json($b))'>✏️ Edit</button>
                                    <form action="{{ route('admin.banners.delete', $b->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="width:100%;">🗑️ Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 4: CATEGORIES & MEGA MENU MANAGER (FULL CRUD)
                 ===================================================== -->
            <section id="tab-categories" class="admin-panel {{ $activeTab === 'categories' ? 'active' : '' }}">
                <div class="grid-2">
                    <div class="card">
                        <div class="card-header">
                            <h3>+ Create New Story Category</h3>
                        </div>
                        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Category Name *</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. Lehengas / Winter Jackets" required>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Segment *</label>
                                    <select name="segment" class="form-control">
                                        <option value="women">Women</option>
                                        <option value="men">Men</option>
                                        <option value="kids">Kids</option>
                                        <option value="home">Home</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Story Ring Badge</label>
                                    <input type="text" name="badge" class="form-control" placeholder="HOT / 70% OFF / NEW">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Category Bubble Image: Upload File OR enter URL</label>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">📁 Upload from PC</label>
                                        <input type="file" name="image_file" accept="image/*" class="form-control" style="padding:7px;">
                                    </div>
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">🌐 Or Image URL</label>
                                        <input type="text" name="image" class="form-control" value="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=300&q=80">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Display Sort Order</label>
                                <input type="number" name="sort_order" class="form-control" value="1">
                            </div>
                            <button type="submit" class="btn btn-pink" style="width:100%;">+ Save Category to SQLite</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>🗂️ All Store Categories ({{ $categories->count() }})</h3>
                        </div>
                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Bubble</th>
                                        <th>Name & Slug</th>
                                        <th>Segment</th>
                                        <th>Badge</th>
                                        <th>Products</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categories as $cat)
                                        <tr>
                                            <td><img src="{{ $cat->image }}" alt="" style="width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid #D3145A;"></td>
                                            <td><b>{{ $cat->name }}</b><br><span style="font-size:11px;color:#64748B;">{{ $cat->slug }}</span></td>
                                            <td><span class="status-pill blue">{{ strtoupper($cat->segment) }}</span></td>
                                            <td>{!! $cat->badge ? '<span class="status-pill amber">'.$cat->badge.'</span>' : '—' !!}</td>
                                            <td><b>{{ $cat->products_count }}</b></td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-edit" onclick='openEditCategory(@json($cat))'>✏️ Edit</button>
                                                    <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger">🗑️</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 5: PRODUCTS & INVENTORY CRUD
                 ===================================================== -->
            <section id="tab-products" class="admin-panel {{ $activeTab === 'products' ? 'active' : '' }}">
                <div class="grid-2">
                    <div class="card">
                        <div class="card-header">
                            <h3>+ Add New Product to Catalog</h3>
                        </div>
                        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Product Title *</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Royal Zari Silk Anarkali Kurta Set" required>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Brand Name *</label>
                                    <input type="text" name="brand" class="form-control" placeholder="e.g. Biba / Libas / Roadster" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Category *</label>
                                    <select name="category_id" class="form-control" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ strtoupper($cat->segment) }} — {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Selling Price (₹) *</label>
                                    <input type="number" name="price" class="form-control" placeholder="549" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Original MRP (₹) *</label>
                                    <input type="number" name="mrp" class="form-control" placeholder="1999" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Stock Qty</label>
                                    <input type="number" name="stock" class="form-control" value="50">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Main Product Image: Upload File OR enter URL</label>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">📁 Upload File (PC)</label>
                                        <input type="file" name="image_file" accept="image/*" class="form-control" style="padding:7px;">
                                    </div>
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">🌐 Or Image URL</label>
                                        <input type="text" name="image" class="form-control" value="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=700&q=80">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Additional Gallery Images (Upload multiple files)</label>
                                <input type="file" name="gallery_files[]" multiple accept="image/*" class="form-control" style="padding:7px;">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Sizes (comma separated)</label>
                                    <input type="text" name="sizes_csv" class="form-control" value="S, M, L, XL, XXL">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Colors (comma separated)</label>
                                    <input type="text" name="colors_csv" class="form-control" value="Wine Red, Royal Blue">
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Fabric / Material</label>
                                    <input type="text" name="fabric" class="form-control" value="100% Pure Cotton Silk">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Highlight Badge</label>
                                    <input type="text" name="badge" class="form-control" placeholder="BESTSELLER / BOGO / NEW">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Detailed product description..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-pink" style="width:100%;">+ Save Product to Catalog</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>🛍️ All Products ({{ $products->count() }})</h3>
                            <input type="text" placeholder="Filter products..." onkeyup="filterAdminTable(this.value, 'adminProductsTable')" class="form-control" style="max-width:220px;">
                        </div>
                        <div style="overflow-x:auto;">
                            <table id="adminProductsTable">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Brand & Title</th>
                                        <th>Category</th>
                                        <th>Price / MRP</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $prod)
                                        <tr>
                                            <td><img src="{{ $prod->image }}" alt="" style="width:46px;height:58px;object-fit:cover;border-radius:6px;"></td>
                                            <td>
                                                <b style="color:#D3145A;">{{ $prod->brand }}</b>
                                                @if($prod->badge)
                                                    <span class="status-pill amber" style="font-size:9.5px;padding:1px 6px;">{{ $prod->badge }}</span>
                                                @endif
                                                <div style="font-weight:600;max-width:230px;">{{ $prod->title }}</div>
                                            </td>
                                            <td><span class="status-pill blue">{{ strtoupper($prod->segment) }}</span><br><span style="font-size:11.5px;color:#64748B;">{{ $prod->category?->name }}</span></td>
                                            <td><b>₹{{ $prod->price }}</b><br><del style="font-size:11px;color:#94A3B8;">₹{{ $prod->mrp }}</del> <span style="color:#16A34A;font-size:11px;font-weight:700;">({{ $prod->discount_percent }}% off)</span></td>
                                            <td><b>{{ $prod->stock }}</b></td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-edit" onclick='openEditProduct(@json($prod))'>✏️ Edit</button>
                                                    <form action="{{ route('admin.products.delete', $prod->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger">🗑️</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 6: SCRAPBOOK LOOKS MANAGER (FULL CRUD)
                 ===================================================== -->
            <section id="tab-looks" class="admin-panel {{ $activeTab === 'looks' ? 'active' : '' }}">
                <div class="grid-2">
                    <div class="card">
                        <div class="card-header">
                            <h3>+ Create Curated Scrapbook Look</h3>
                        </div>
                        <form action="{{ route('admin.looks.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Scrapbook Look Title *</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Royal Festive Sangeet Look" required>
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Curator / Stylist Name *</label>
                                    <input type="text" name="curator_name" class="form-control" value="Ankita Manot" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Segment *</label>
                                    <select name="segment" class="form-control">
                                        <option value="women">Women</option>
                                        <option value="men">Men</option>
                                        <option value="kids">Kids</option>
                                        <option value="home">Home</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Style Tag</label>
                                <input type="text" name="style_tag" class="form-control" value="+27">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Cover Image: Upload File OR enter URL</label>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">📁 Upload File</label>
                                        <input type="file" name="cover_image_file" accept="image/*" class="form-control" style="padding:7px;">
                                    </div>
                                    <div>
                                        <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">🌐 Or Image URL</label>
                                        <input type="text" name="cover_image" class="form-control" placeholder="https://...">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Outfit styling notes..."></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Select Products in this Look (2 to 4 items) *</label>
                                <div style="max-height:200px;overflow-y:auto;border:1px solid #CBD5E1;border-radius:8px;padding:8px;display:grid;grid-template-columns:1fr;gap:5px;">
                                    @foreach($products as $pItem)
                                        <label style="display:flex;align-items:center;gap:8px;font-size:12px;cursor:pointer;">
                                            <input type="checkbox" name="product_ids[]" value="{{ $pItem->id }}">
                                            <img src="{{ $pItem->image }}" alt="" style="width:28px;height:34px;object-fit:cover;border-radius:3px;">
                                            <span><b>{{ $pItem->brand }}</b> — {{ $pItem->title }} (₹{{ $pItem->price }})</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pink" style="width:100%;">+ Publish Scrapbook Look</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>✨ Active Scrapbook Looks ({{ $looks->count() }})</h3>
                        </div>
                        @foreach($looks as $look)
                            <div style="display:flex;gap:14px;padding:12px;border:1px solid var(--border);border-radius:10px;margin-bottom:12px;align-items:center;">
                                <img src="{{ $look->cover_image }}" alt="" style="width:74px;height:94px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                                <div style="flex:1;">
                                    <span class="status-pill blue">{{ strtoupper($look->segment) }}</span>
                                    <span class="status-pill amber">{{ $look->style_tag }}</span>
                                    <h4 style="font-size:14.5px;margin-top:4px;">{{ $look->title }}</h4>
                                    <p style="font-size:12px;color:#64748B;">By {{ $look->curator_name }} ({{ $look->curator_handle }}) • {{ $look->likes_count }} Likes</p>
                                </div>
                                <form action="{{ route('admin.looks.delete', $look->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 7: ORDERS & SHIPMENTS MANAGEMENT
                 ===================================================== -->
            <section id="tab-orders" class="admin-panel {{ $activeTab === 'orders' ? 'active' : '' }}">
                <div class="card">
                    <div class="card-header">
                        <h3>📦 Complete Customer Orders & Shipment Lifecycle ({{ $orders->count() }})</h3>
                    </div>
                    @if($orders->count() === 0)
                        <p style="padding:20px;color:#64748B;">No orders placed yet.</p>
                    @else
                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order ID & Date</th>
                                        <th>Customer & Address</th>
                                        <th>Ordered Items</th>
                                        <th>Payment & Total</th>
                                        <th>Update Order Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        <tr>
                                            <td>
                                                <b style="color:#D3145A;font-size:13.5px;">{{ $order->order_number }}</b>
                                                <div style="font-size:11px;color:#64748B;">{{ $order->created_at?->format('d M Y, h:i A') }}</div>
                                            </td>
                                            <td>
                                                <b>{{ $order->customer_name }}</b> ({{ $order->customer_phone }})
                                                <div style="font-size:11.5px;color:#64748B;max-width:220px;">
                                                    {{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}
                                                </div>
                                            </td>
                                            <td>
                                                @foreach($order->items as $item)
                                                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;font-size:11.5px;">
                                                        <img src="{{ $item->product_image }}" alt="" style="width:26px;height:32px;object-fit:cover;border-radius:3px;">
                                                        <span><b>{{ $item->product_brand }}</b> ({{ $item->size }} × {{ $item->quantity }})</span>
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td>
                                                <b style="font-size:14.5px;">₹{{ number_format($order->total_amount) }}</b>
                                                <div style="font-size:11px;color:#059669;font-weight:700;">{{ $order->payment_method }} • {{ $order->payment_status }}</div>
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" style="display:flex;gap:6px;">
                                                    @csrf
                                                    <select name="order_status" onchange="this.form.submit()" class="form-control" style="padding:6px 8px;font-size:12px;font-weight:700;">
                                                        @foreach(['Confirmed', 'Packed', 'Shipped', 'Out for Delivery', 'Delivered', 'Cancelled'] as $st)
                                                            <option value="{{ $st }}" {{ $order->order_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                            <td>
                                                <div style="display:flex;gap:6px;">
                                                    <button type="button" class="btn btn-edit" onclick='openOrderDetails(@json($order))' title="View Full Order & Invoice">👁️ View</button>
                                                    <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger" title="Delete Order">🗑️</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            <!-- =====================================================
                 TAB 8: COUPONS & PROMO OFFERS CRUD
                 ===================================================== -->
            <section id="tab-coupons" class="admin-panel {{ $activeTab === 'coupons' ? 'active' : '' }}">
                <div class="grid-2">
                    <div class="card">
                        <div class="card-header">
                            <h3>+ Create / Update Promo Coupon</h3>
                        </div>
                        <form action="{{ route('admin.coupons.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Coupon Code *</label>
                                <input type="text" name="code" class="form-control" placeholder="e.g. SUMMER300" style="text-transform:uppercase;" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Offer Title *</label>
                                <input type="text" name="title" class="form-control" placeholder="Flat ₹300 OFF on Orders Above ₹1299" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <input type="text" name="description" class="form-control" placeholder="Applicable on all categories">
                            </div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                                <div class="form-group">
                                    <label class="form-label">Discount Type</label>
                                    <select name="discount_type" class="form-control">
                                        <option value="flat">Flat Amount (₹)</option>
                                        <option value="percent">Percentage (%)</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Discount Value *</label>
                                    <input type="number" name="discount_value" class="form-control" placeholder="200" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Minimum Order Amount (₹) *</label>
                                <input type="number" name="min_order_amount" class="form-control" value="499" required>
                            </div>
                            <button type="submit" class="btn btn-pink" style="width:100%;">+ Save Coupon Code</button>
                        </form>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3>🎟️ Active Coupons ({{ $coupons->count() }})</h3>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Title</th>
                                    <th>Discount</th>
                                    <th>Min Order</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coupons as $c)
                                    <tr>
                                        <td><b style="color:#D3145A;">{{ $c->code }}</b></td>
                                        <td>{{ $c->title }}</td>
                                        <td><b>{{ $c->discount_type === 'percent' ? $c->discount_value.'%' : '₹'.$c->discount_value }}</b></td>
                                        <td>₹{{ $c->min_order_amount }}</td>
                                        <td>
                                            <form action="{{ route('admin.coupons.delete', $c->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- =====================================================
                 TAB 9: CUSTOMER REVIEWS MODERATION
                 ===================================================== -->
            <section id="tab-reviews" class="admin-panel {{ $activeTab === 'reviews' ? 'active' : '' }}">
                <div class="card">
                    <div class="card-header">
                        <h3>⭐ Customer Product Reviews ({{ $reviews->count() }})</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Reviewer</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $rev)
                                <tr>
                                    <td><b>{{ $rev->product?->brand }}</b> — {{ $rev->product?->title }}</td>
                                    <td>{{ $rev->reviewer_name }}</td>
                                    <td><span class="status-pill green">{{ $rev->rating }} ★</span></td>
                                    <td>{{ $rev->comment }}</td>
                                    <td>
                                        <form action="{{ route('admin.reviews.delete', $rev->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>

    <!-- DYNAMIC EDIT MODAL FOR PRODUCTS, CATEGORIES & BANNERS -->
    <div class="modal-backdrop" id="editModal" onclick="closeEditModal()">
        <div class="modal-box" onclick="event.stopPropagation()" id="editModalContent"></div>
    </div>

    <script>
        const CATEGORIES_LIST = @json($categories);

        const TAB_TITLES = {
            overview: '📊 ড্যাশবোর্ড ওভারভিউ',
            orders: '📦 অর্ডার ম্যানেজমেন্ট',
            products: '🛍️ প্রোডাক্ট ও ইনভেন্টরি',
            categories: '🗂️ ক্যাটাগরি সমূহ',
            banners: '🖼️ হিরো ব্যানার ও স্লাইডার',
            looks: '✨ স্ক্র্যাপবুক লুকস',
            coupons: '🎟️ কুপন ও স্পেশাল ছাড়',
            reviews: '⭐ কাস্টমার রিভিউ',
            settings: '🎨 ওয়েবসাইট ও CMS সেটিংস'
        };

        function toggleAdminSidebar() {
            const sb = document.getElementById('adminSidebar');
            const bd = document.getElementById('adminBackdrop');
            if (sb) sb.classList.toggle('open');
            if (bd) bd.classList.toggle('active');
        }

        function closeAdminSidebar() {
            const sb = document.getElementById('adminSidebar');
            const bd = document.getElementById('adminBackdrop');
            if (sb) sb.classList.remove('open');
            if (bd) bd.classList.remove('active');
        }

        function switchTab(tabId, btnEl) {
            document.querySelectorAll('.admin-panel').forEach(p => p.classList.remove('active'));
            const target = document.getElementById('tab-' + tabId);
            if (target) target.classList.add('active');

            document.querySelectorAll('.sidebar-menu .menu-btn').forEach(b => b.classList.remove('active'));
            if (btnEl) {
                btnEl.classList.add('active');
            } else {
                const match = document.querySelector(`.sidebar-menu .menu-btn[onclick*="'${tabId}'"]`);
                if (match) match.classList.add('active');
            }

            const heading = document.getElementById('topbarHeading');
            if (heading && TAB_TITLES[tabId]) {
                heading.innerText = TAB_TITLES[tabId];
            }

            closeAdminSidebar();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function filterAdminTable(query, tableId) {
            const q = query.toLowerCase();
            document.querySelectorAll(`#${tableId} tbody tr`).forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('open');
        }

        function openEditProduct(prod) {
            const catOptions = CATEGORIES_LIST.map(c =>
                `<option value="${c.id}" ${c.id === prod.category_id ? 'selected' : ''}>${c.segment.toUpperCase()} — ${c.name}</option>`
            ).join('');

            const sizesStr = Array.isArray(prod.sizes) ? prod.sizes.join(', ') : 'S, M, L, XL';
            const colorsStr = Array.isArray(prod.colors) ? prod.colors.join(', ') : 'Default';

            document.getElementById('editModalContent').innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3>✏️ Edit Product #${prod.id}</h3>
                    <button type="button" onclick="closeEditModal()" style="border:none;background:#F1F5F9;width:32px;height:32px;border-radius:50%;cursor:pointer;">✕</button>
                </div>
                <form action="/admin/products/${prod.id}/update" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <label class="form-label">Product Title</label>
                        <input type="text" name="title" class="form-control" value="${prod.title}" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" value="${prod.brand}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">${catOptions}</select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" name="price" class="form-control" value="${prod.price}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">MRP (₹)</label>
                            <input type="number" name="mrp" class="form-control" value="${prod.mrp}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" value="${prod.stock}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Product Image: Upload File OR Update URL</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div>
                                <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">📁 Upload New File</label>
                                <input type="file" name="image_file" accept="image/*" class="form-control" style="padding:7px;">
                            </div>
                            <div>
                                <label style="font-size:11px;color:#64748B;font-weight:600;display:block;margin-bottom:4px;">🌐 Current / New URL</label>
                                <input type="text" name="image" class="form-control" value="${prod.image}">
                            </div>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label">Sizes</label>
                            <input type="text" name="sizes_csv" class="form-control" value="${sizesStr}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Colors</label>
                            <input type="text" name="colors_csv" class="form-control" value="${colorsStr}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Badge</label>
                            <input type="text" name="badge" class="form-control" value="${prod.badge || ''}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2">${prod.description || ''}</textarea>
                    </div>
                    <button type="submit" class="btn btn-pink" style="width:100%;">💾 Update Product</button>
                </form>
            `;
            document.getElementById('editModal').classList.add('open');
        }

        function openOrderDetails(order) {
            const itemsHtml = (order.items || []).map(item => `
                <div style="display:flex;gap:12px;padding:10px;border-bottom:1px solid #E2E8F0;align-items:center;">
                    <img src="${item.product_image || 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=120&q=80'}" style="width:48px;height:60px;object-fit:cover;border-radius:4px;">
                    <div style="flex:1;">
                        <div style="font-weight:700;font-size:13px;color:#0F172A;">${item.product_title || 'Item'}</div>
                        <div style="font-size:11.5px;color:#64748B;">Brand: <b>${item.product_brand || ''}</b> | Size: <b>${item.size || 'Free'}</b> | Color: <b>${item.color || 'Default'}</b></div>
                        <div style="font-size:12.5px;font-weight:700;color:#D3145A;margin-top:2px;">₹${item.price} × ${item.quantity} = ₹${item.price * item.quantity}</div>
                    </div>
                </div>
            `).join('');

            document.getElementById('editModalContent').innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;border-bottom:1px solid #E2E8F0;padding-bottom:10px;">
                    <div>
                        <h3 style="color:#D3145A;">📦 Order #${order.order_number}</h3>
                        <span style="font-size:12px;color:#64748B;">Placed on ${new Date(order.created_at).toLocaleString()}</span>
                    </div>
                    <button type="button" onclick="closeEditModal()" style="border:none;background:#F1F5F9;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:16px;">✕</button>
                </div>
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;background:#F8FAFC;padding:12px;border-radius:8px;margin-bottom:14px;font-size:12.5px;">
                    <div>
                        <div style="font-weight:700;color:#0F172A;margin-bottom:4px;">👤 Customer Details:</div>
                        <div><b>Name:</b> ${order.customer_name || 'N/A'}</div>
                        <div><b>Phone:</b> ${order.customer_phone || 'N/A'}</div>
                        <div><b>Email:</b> ${order.customer_email || 'N/A'}</div>
                    </div>
                    <div>
                        <div style="font-weight:700;color:#0F172A;margin-bottom:4px;">📍 Delivery Address:</div>
                        <div>${order.address || ''}, ${order.city || ''}, ${order.state || ''} - ${order.pincode || ''}</div>
                        <div style="margin-top:4px;"><b>Payment:</b> ${order.payment_method || 'COD'} (${order.payment_status || 'Pending'})</div>
                    </div>
                </div>

                <div style="font-weight:700;font-size:13px;margin-bottom:8px;">Ordered Items (${(order.items || []).length}):</div>
                <div style="max-height:220px;overflow-y:auto;border:1px solid #E2E8F0;border-radius:6px;margin-bottom:14px;">
                    ${itemsHtml || '<p style="padding:10px;color:#64748B;">No item details available.</p>'}
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;background:#FFF;padding:12px;border-top:2px solid #E2E8F0;">
                    <div><b>Status:</b> <span class="status-pill blue">${order.order_status}</span></div>
                    <div style="font-size:16px;font-weight:900;color:#D3145A;">Total Amount: ₹${Number(order.total_amount).toLocaleString()}</div>
                </div>

                <div style="margin-top:14px;display:flex;gap:8px;">
                    <button type="button" onclick="window.print()" class="btn btn-outline" style="flex:1;">🖨️ Print Invoice</button>
                    <button type="button" onclick="closeEditModal()" class="btn btn-pink" style="flex:1;">Close</button>
                </div>
            `;
            document.getElementById('editModal').classList.add('open');
        }

        function openEditCategory(cat) {
            document.getElementById('editModalContent').innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3>✏️ Edit Category: ${cat.name}</h3>
                    <button type="button" onclick="closeEditModal()" style="border:none;background:#F1F5F9;width:32px;height:32px;border-radius:50%;cursor:pointer;">✕</button>
                </div>
                <form action="/admin/categories/${cat.id}/update" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="${cat.name}" required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label">Segment</label>
                            <select name="segment" class="form-control">
                                <option value="women" ${cat.segment === 'women' ? 'selected' : ''}>Women</option>
                                <option value="men" ${cat.segment === 'men' ? 'selected' : ''}>Men</option>
                                <option value="kids" ${cat.segment === 'kids' ? 'selected' : ''}>Kids</option>
                                <option value="home" ${cat.segment === 'home' ? 'selected' : ''}>Home</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Badge</label>
                            <input type="text" name="badge" class="form-control" value="${cat.badge || ''}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control" value="${cat.image}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="${cat.sort_order}">
                    </div>
                    <button type="submit" class="btn btn-pink" style="width:100%;">💾 Update Category</button>
                </form>
            `;
            document.getElementById('editModal').classList.add('open');
        }

        function openEditBanner(b) {
            document.getElementById('editModalContent').innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3>✏️ Edit Hero Banner</h3>
                    <button type="button" onclick="closeEditModal()" style="border:none;background:#F1F5F9;width:32px;height:32px;border-radius:50%;cursor:pointer;">✕</button>
                </div>
                <form action="/admin/banners/${b.id}/update" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="${b.title}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="${b.subtitle || ''}">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                        <div class="form-group">
                            <label class="form-label">Segment</label>
                            <select name="segment" class="form-control">
                                <option value="all" ${b.segment === 'all' ? 'selected' : ''}>All</option>
                                <option value="women" ${b.segment === 'women' ? 'selected' : ''}>Women</option>
                                <option value="men" ${b.segment === 'men' ? 'selected' : ''}>Men</option>
                                <option value="kids" ${b.segment === 'kids' ? 'selected' : ''}>Kids</option>
                                <option value="home" ${b.segment === 'home' ? 'selected' : ''}>Home</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Offer Tag</label>
                            <input type="text" name="offer_tag" class="form-control" value="${b.offer_tag || ''}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image" class="form-control" value="${b.image}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">CTA Button Text</label>
                        <input type="text" name="cta_text" class="form-control" value="${b.cta_text || 'SHOP NOW'}">
                    </div>
                    <button type="submit" class="btn btn-pink" style="width:100%;">💾 Update Banner</button>
                </form>
            `;
            document.getElementById('editModal').classList.add('open');
        }
    </script>
</body>
</html>
