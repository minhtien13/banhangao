<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="/template/images/banner.jpg" type="" />
    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Mulish:wght@300;400;500;600;800&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    {{-- SEO Meta Tags --}}
    <meta name="description" content="{{ $meta_desc ?? 'SHOPBASIC io vn - áo, quần, nón, túi xách cao cấp, thời trang nam nữ 24/7 chất lượng cao, giá cả hợp lý.' }}" />
    <meta name="keywords" content="{{ $meta_keywords ?? 'shopbasic, shopbasic io vn, thời trang nam, thời trang nữ, áo, quần, nón, túi xách, mua sắm 24/7' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ url()->current() }}" />

    {{-- Open Graph / Facebook SEO --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $title ?? 'SHOPBASIC.IO.VN - Thời Trang Nam Nữ 24/7' }}" />
    <meta property="og:description" content="{{ $meta_desc ?? 'SHOPBASIC io vn - áo, quần, nón, túi xách cao cấp, thời trang nam nữ 24/7 chất lượng cao, giá cả hợp lý.' }}" />
    <meta property="og:image" content="{{ $meta_image ?? 'https://www.shopbasic.io.vn/template/images/logo.jpg' }}" />
    <meta property="og:image:secure_url" content="{{ $meta_image ?? 'https://www.shopbasic.io.vn/template/images/logo.jpg' }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="SHOPBASIC" />

    {{-- Twitter SEO --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $title ?? 'SHOPBASIC.IO.VN - Thời Trang Nam Nữ 24/7' }}" />
    <meta name="twitter:description" content="{{ $meta_desc ?? 'SHOPBASIC io vn - áo, quần, nón, túi xách cao cấp, thời trang nam nữ 24/7 chất lượng cao, giá cả hợp lý.' }}" />
    <meta name="twitter:image" content="{{ $meta_image ?? 'https://www.shopbasic.io.vn/template/images/logo.jpg' }}" />

    <link rel="stylesheet" href="/template/css/reset.css" />
    <link rel="stylesheet" href="/template/css/main.css" />
    <link rel="stylesheet" href="/template/css/base.css" />
    <link rel="stylesheet" href="/template/css/customer.css" />
