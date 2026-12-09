<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seo = \App\Models\SeoSetting::cached();
        $pageHeading = trim($__env->yieldContent('title'));
        $documentTitle = $pageHeading !== '' ? $pageHeading.' | '.$seo->site_name : $seo->title;
    @endphp
    <title>{{ $documentTitle }}</title>
    <meta name="description" content="{{ $seo->description }}">
    @if (filled($seo->keywords))
        <meta name="keywords" content="{{ $seo->keywords }}">
    @endif
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $seo->site_name }}">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:description" content="{{ $seo->description }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $documentTitle }}">
    <meta name="twitter:description" content="{{ $seo->description }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@1,700&family=Barlow:wght@400;500;600;700&family=Zen+Kaku+Gothic+New:wght@400;500;700;900&display=swap">
    <style>
        :root { --navy:#101a52; --red:#dd1f1c; --pale:#eef1f8; --ink:#0b1130; --mut:#4b5478; --line:#cfd6e8; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:"Barlow","Zen Kaku Gothic New",sans-serif; color:var(--ink); background:#fff; line-height:1.65; }
        html[lang=ja] body { line-height:1.85; }
        html[lang=id] .t[lang=ja], html[lang=ja] .t[lang=id] { display:none; }
        a { color:inherit; }
        img { max-width:100%; display:block; }
        .wrap { width:min(1160px, calc(100% - 40px)); margin-inline:auto; }
        .top { position:sticky; top:0; z-index:20; display:flex; align-items:center; justify-content:space-between; gap:20px; min-height:76px; padding:0 20px; background:#fff; box-shadow:0 1px 0 var(--line); }
        .brand { display:flex; align-items:center; gap:12px; text-decoration:none; }
        .brand img { height:52px; width:auto; }
        .nav { display:flex; gap:18px; align-items:center; font-weight:600; }
        .nav a { text-decoration:none; padding:8px 0; border-bottom:3px solid transparent; }
        .nav a:hover, .nav a[aria-current=page] { border-color:var(--red); }
        .sub { position:relative; }
        .sub .kids { display:none; position:absolute; top:100%; left:0; min-width:220px; background:#fff; border:1px solid var(--line); padding:8px 0; }
        .sub:hover .kids, .sub:focus-within .kids { display:block; }
        .sub .kids a { display:block; padding:8px 14px; border:0; }
        .lang { display:flex; border:2px solid var(--navy); }
        .lang button { border:0; background:#fff; color:var(--navy); font:600 14px/1 Barlow,sans-serif; min-height:40px; padding:0 12px; cursor:pointer; }
        .lang button[aria-pressed=true] { background:var(--navy); color:#fff; }
        .hero { background:var(--navy); color:#fff; padding:72px 0; }
        .hero h1 { margin:0; font-family:"Barlow Condensed",sans-serif; font-style:italic; font-size:clamp(42px,6vw,76px); line-height:.95; }
        .hero p { max-width:38rem; font-size:1.15rem; }
        .btn { display:inline-flex; align-items:center; min-height:52px; padding:8px 28px; background:var(--red); color:#fff; font-weight:700; text-decoration:none; clip-path:polygon(12px 0,100% 0,calc(100% - 12px) 100%,0 100%); }
        .sec { padding:72px 0; }
        .sec.pale { background:var(--pale); }
        .sec h2 { margin:0 0 8px; font-family:"Barlow Condensed",sans-serif; font-style:italic; font-size:clamp(36px,4vw,56px); }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:22px; }
        .card { background:#fff; box-shadow:0 8px 24px rgba(16,26,82,.08); overflow:hidden; }
        .card img { width:100%; height:180px; object-fit:cover; }
        .card div, .block { padding:20px; }
        .card h3, .block h3 { margin:0 0 8px; }
        .note { color:var(--red); font-weight:700; }
        .steps { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:18px; counter-reset:step; }
        .steps article { border-top:3px solid var(--red); padding-top:12px; }
        .steps article:before { counter-increment:step; content:counter(step); font:italic 700 36px/1 "Barlow Condensed",sans-serif; color:var(--red); }
        .prose { white-space:pre-line; }
        .ft { background:var(--pale); padding:40px 0; font-size:15px; }
        .ft .wrap { display:flex; gap:32px; align-items:center; flex-wrap:wrap; justify-content:space-between; }
        .ft img { width:150px; height:auto; }
        .ft address { font-style:normal; flex:1; min-width:230px; }
        .ft ul { list-style:none; padding:0; margin:0; display:flex; gap:22px; flex-wrap:wrap; }
        .hero.compact { padding:36px 0 28px; }
        .hero.compact h1 { font-size:clamp(32px,4vw,48px); }
        .docs { width:min(860px,100%); margin-inline:auto; display:flex; flex-direction:column; gap:64px; }
        .paper h2 { margin:0 0 14px; font-family:Barlow,sans-serif; font-style:normal; font-weight:700; font-size:1.45rem; }
        .sheet { background:var(--pale); padding:18px; margin-top:18px; }
        .sheet iframe { display:block; width:100%; height:min(82vh, 980px); border:0; background:#fff; box-shadow:0 18px 48px rgba(16,26,82,.16); }
        .sheet img { width:100%; height:auto; max-height:82vh; object-fit:contain; margin:0 auto; background:#fff; box-shadow:0 18px 48px rgba(16,26,82,.16); }
        .paper .btn { margin-top:18px; }
        @media (max-width: 860px) {
            .top { flex-wrap:wrap; padding:12px; }
            .nav { width:100%; overflow:auto; }
        }
    </style>
</head>
<body>
    <header class="top">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-kizunawawonii.webp') }}" alt="{{ config('app.name') }}">
        </a>
        <nav class="nav" aria-label="Menu">
            @foreach ($menus as $menu)
                @if ($menu->children->isNotEmpty())
                    <div class="sub">
                        <a href="{{ $menu->href() }}" @if ($menu->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif @if (request()->url() === $menu->href()) aria-current="page" @endif>
                            <span class="t" lang="id">{{ $menu->label_id }}</span>
                            <span class="t" lang="ja">{{ $menu->label_ja ?: $menu->label_id }}</span>
                        </a>
                        <div class="kids">
                            @foreach ($menu->children as $child)
                                <a href="{{ $child->href() }}" @if ($child->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif>
                                    <span class="t" lang="id">{{ $child->label_id }}</span>
                                    <span class="t" lang="ja">{{ $child->label_ja ?: $child->label_id }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $menu->href() }}" @if ($menu->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif @if (request()->url() === $menu->href()) aria-current="page" @endif>
                        <span class="t" lang="id">{{ $menu->label_id }}</span>
                        <span class="t" lang="ja">{{ $menu->label_ja ?: $menu->label_id }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="lang" role="group" aria-label="Bahasa">
            <button type="button" data-lang="id" aria-pressed="true">ID</button>
            <button type="button" data-lang="ja" aria-pressed="false">日本語</button>
        </div>
    </header>
    @yield('content')
    <footer class="ft">
        <div class="wrap">
            <img src="{{ asset('images/footer-logo.webp') }}" width="640" height="427" alt="Logo LPK Kizuna Wawonii Indonesia">
            <address>
                <b>{{ $contact?->organization ?: 'LPK Kizuna Wawonii Indonesia' }}</b><br>
                <span class="t" lang="id">{{ $contact?->address_id }}</span>
                <span class="t" lang="ja">{{ $contact?->address_ja }}</span>
                @if (filled($contact?->email))
                    <br><a href="{{ $contact->mailto() }}">{{ $contact->email }}</a>
                @endif
            </address>
            <ul>
                @foreach ($contact?->links ?? [] as $link)
                    @php
                        $href = (string) $link->url;
                        if (str_starts_with($href, '#')) {
                            $href = url('/').$href;
                        }
                    @endphp
                    <li>
                        <a href="{{ $href }}">
                            <span class="t" lang="id">{{ $link->label_id }}</span>
                            <span class="t" lang="ja">{{ $link->label_ja ?: $link->label_id }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <small>{{ $contact?->copyright }}</small>
        </div>
    </footer>
    <script src="{{ asset('js/site-lang.js') }}"></script>
</body>
</html>
