<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'EECMY-CES Theological College')</title>
  <meta name="description" content="EECMY-CES Theological College, Addis Ababa. Serving the Whole Person.">
  <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600&family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Noto+Sans+Ethiopic:wght@400;600&family=Noto+Serif+Ethiopic:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      colors: { ink: '#123524', flame: '#f97316', ember: '#c2410c', paper: '#f6f7f3' },
      fontFamily: { serif: ['Newsreader', 'Noto Serif Ethiopic', 'serif'], sans: ['Figtree', 'Noto Sans Ethiopic', 'sans-serif'] }
    } } }
  </script>
  <style type="text/tailwindcss">
    @layer components {
      .btn { @apply inline-block rounded-full bg-flame px-7 py-3.5 font-semibold text-ink transition-colors duration-200 hover:bg-ink hover:text-white; }
      .btn-light { @apply inline-block rounded-full bg-flame px-6 py-3 font-semibold text-ink transition-colors duration-200 hover:bg-white; }
    }
  </style>
  <style>
    .swiper { padding-bottom: 2.5rem; }
    .swiper-pagination-bullet-active { background: #f97316 !important; }
    .vid.failed .fallback { display: flex; }
    @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
  </style>
</head>
<body class="bg-paper text-stone-800 font-sans antialiased">
@php
  $locales = ['en' => 'EN', 'am' => 'አማ', 'om' => 'OM'];
  $current = Route::currentRouteName();
  $nav = trans('site.nav');
  $pages = ['home', 'about', 'programs', 'admissions', 'announcements', 'donate', 'contact'];
@endphp
<header class="fixed inset-x-0 top-0 z-50 bg-paper/95 backdrop-blur border-b border-stone-200">
  <div class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between gap-4">
    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
      <img src="{{ asset('images/logo.png') }}" alt="EECMY-CES logo" class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
      <span class="leading-tight hidden sm:block">
        <span class="block font-serif text-lg text-ink font-semibold">EECMY-CES</span>
        <span class="block text-xs text-stone-500">Theological College</span>
      </span>
    </a>
    <nav class="hidden lg:flex items-center gap-6 text-sm font-medium">
      @foreach ($pages as $p)
        <a href="{{ route($p) }}" class="py-1 border-b-2 transition-colors {{ $current === $p ? 'border-flame text-ink' : 'border-transparent hover:text-ember' }}">{{ $nav[$p] }}</a>
      @endforeach
    </nav>
    <div class="flex items-center gap-3">
      <div class="flex text-xs font-semibold border border-stone-300 rounded-full overflow-hidden">
        @foreach ($locales as $code => $label)
          <a href="{{ route($current, ['locale' => $code]) }}" class="px-2.5 py-1.5 {{ app()->getLocale() === $code ? 'bg-ink text-white' : 'hover:bg-stone-200' }}">{{ $label }}</a>
        @endforeach
      </div>
      <a href="{{ config('site.apply_url') }}" target="_blank" rel="noopener" class="btn !px-5 !py-2 text-sm hidden sm:inline-block">{{ __('site.apply_now') }}</a>
      <button id="burger" class="lg:hidden p-2" aria-label="Menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
    </div>
  </div>
  <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-paper px-5 py-3 flex-col text-sm font-medium">
    @foreach ($pages as $p)
      <a class="block py-2 {{ $current === $p ? 'text-ember font-semibold' : '' }}" href="{{ route($p) }}">{{ $nav[$p] }}</a>
    @endforeach
    <a class="block py-2 text-ember font-semibold" href="{{ config('site.apply_url') }}" target="_blank" rel="noopener">{{ __('site.apply_now') }}</a>
  </div>
</header>

<main class="pt-16">@yield('content')</main>

<footer class="bg-ink text-stone-200 mt-24">
  <div class="max-w-6xl mx-auto px-5 py-14 grid gap-10 md:grid-cols-4 text-sm">
    <div class="md:col-span-2">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-4 group">
        <span class="transition-transform duration-300 group-hover:scale-105">
          <img src="{{ asset('images/logo-white.png') }}" alt="EECMY-CES logo" class="h-14 md:h-16 w-auto">
        </span>
        <span>
          <span class="block font-serif text-2xl text-white leading-tight">EECMY-CES</span>
          <span class="block text-stone-300">Theological College</span>
        </span>
      </a>
      <p class="mt-4 text-flame font-serif text-lg">{{ __('site.motto') }}</p>
    </div>
    <div class="flex flex-col gap-1.5">
      @foreach ($pages as $p)
        <a class="hover:text-flame transition-colors" href="{{ route($p) }}">{{ $nav[$p] }}</a>
      @endforeach
    </div>
    <div class="space-y-1.5">
      <p>{{ __('site.address') }}</p>
      <p>{{ config('site.phone') }}</p>
      <p>{{ config('site.email') }}</p>
      <a class="inline-block pt-1 hover:text-flame" href="https://www.facebook.com/share/1Hx2Tmkemj/" target="_blank" rel="noopener">Facebook</a>
    </div>
  </div>
  <p class="border-t border-white/10 text-center text-xs text-stone-400 py-4">© {{ date('Y') }} EECMY-CES Theological College</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
<script>
  document.getElementById('burger').addEventListener('click', () => {
    const m = document.getElementById('mobile-menu');
    m.classList.toggle('hidden'); m.classList.toggle('flex');
  });
  AOS.init({ duration: 700, once: true, disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches });
  window.makeSwiper = (sel, bp) => new Swiper(sel, {
    spaceBetween: 20, slidesPerView: 1, grabCursor: true,
    autoplay: { delay: 3800, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: sel + ' .swiper-pagination', clickable: true },
    breakpoints: bp,
  });
</script>
@stack('scripts')
</body>
</html>
