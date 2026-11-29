<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->title }} • MDX Fashion</title>
    <!-- Open Graph for WhatsApp, Facebook, Telegram rich media card previews -->
    <meta property="og:type" content="product">
    <meta property="og:site_name" content="MDX Fashion">
    <meta property="og:title" content="{{ $product->title }} (₹{{ $product->price }})">
    <meta property="og:description" content="ব্র্যান্ড: {{ $product->brand }} • MRP: ₹{{ $product->mrp }} ({{ $product->discount_percent }}% ছাড়) • ক্যাশ অন ডেলিভারি সহজলভ্য">
    <meta property="og:image" content="{{ str_starts_with($product->image, 'http') ? $product->image : url($product->image) }}">
    <meta property="og:image:secure_url" content="{{ str_starts_with($product->image, 'http') ? $product->image : url($product->image) }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="1000">
    <meta property="og:image:alt" content="{{ $product->title }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $product->title }} (₹{{ $product->price }})">
    <meta name="twitter:image" content="{{ str_starts_with($product->image, 'http') ? $product->image : url($product->image) }}">
    <meta http-equiv="refresh" content="0; url={{ route('home', ['q' => $product->title]) }}">
</head>
<body style="font-family:sans-serif;text-align:center;padding:40px 20px;background:#f9fafb;">
    <h2 style="font-size:18px;margin-bottom:12px;">{{ $product->title }}</h2>
    <img src="{{ $product->image }}" alt="{{ $product->title }}" style="max-width:320px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">
    <p style="font-size:16px;font-weight:bold;margin:14px 0 6px;">মূল্য: ₹{{ $product->price }} | <del style="color:#888;">MRP: ₹{{ $product->mrp }}</del></p>
    <a href="{{ route('home', ['q' => $product->title]) }}" style="display:inline-block;padding:12px 24px;background:#D3145A;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold;margin-top:10px;">MDX Fashion-এ সম্পূর্ণ বিবরণ দেখুন</a>
    <script>window.location.href = "{{ route('home', ['q' => $product->title]) }}";</script>
</body>
</html>
