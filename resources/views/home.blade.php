@extends('layouts.app')
@section('content')
@php $m = config('site.media'); $programs = trans('site.programs'); @endphp

<section class="relative min-h-[88vh] flex items-end bg-ink overflow-hidden">
  <img src="{{ asset('images/hero.jpg') }}" alt="" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover">
  <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-transparent"></div>
  <div class="relative max-w-6xl mx-auto px-5 pb-16 md:pb-24 w-full text-white" data-aos="fade-up">
    <p class="font-serif text-flame text-xl mb-3">{{ __('site.motto') }}</p>
    <h1 class="font-serif text-5xl md:text-7xl font-semibold leading-[1.05] max-w-3xl">{{ __('site.hero_title') }}</h1>
    <p class="mt-5 text-lg md:text-xl max-w-xl text-stone-200">{{ __('site.hero_sub') }}</p>
    <div class="mt-8 flex flex-wrap gap-4">
      <a href="{{ config('site.apply_url') }}" target="_blank" rel="noopener" class="btn-light !px-7 !py-3.5">{{ __('site.apply_now') }}</a>
      <a href="{{ route('programs') }}" class="inline-block rounded-full border border-white/70 px-7 py-3.5 font-semibold hover:bg-white hover:text-ink transition-colors">{{ __('site.nav.programs') }}</a>
    </div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-5 -mt-10 relative z-10">
  <div class="grid grid-cols-2 md:grid-cols-4 bg-white rounded-2xl shadow-lg divide-x divide-stone-200">
    @foreach (trans('site.stats') as [$n, $l])
      <div class="p-6 text-center">
        <p class="font-serif text-3xl md:text-4xl text-ink">{{ $n }}</p>
        <p class="text-sm text-stone-500 mt-1">{{ $l }}</p>
      </div>
    @endforeach
  </div>
</section>

<section class="max-w-6xl mx-auto px-5 pt-24 grid md:grid-cols-2 gap-12 items-center">
  <div data-aos="fade-right">
    <h2 class="font-serif text-4xl text-ink">{{ __('site.about_title') }}</h2>
    <p class="mt-4 text-lg leading-relaxed max-w-prose">{{ __('site.about_text') }}</p>
    <a href="{{ route('about') }}" class="btn mt-6">{{ __('site.read_more') }}</a>
  </div>
  <img data-aos="fade-left" src="{{ $m }}/images/image2.jpeg" alt="" loading="lazy" onerror="this.style.visibility='hidden'" class="rounded-2xl w-full h-[420px] object-cover shadow-md bg-stone-200">
</section>

<section class="max-w-6xl mx-auto px-5 pt-24">
  <div class="flex items-end justify-between mb-8">
    <h2 class="font-serif text-4xl text-ink">{{ __('site.programs_title') }}</h2>
    <a href="{{ route('programs') }}" class="text-ember font-semibold hover:underline">{{ __('site.view_all') }}</a>
  </div>
  <div class="swiper" id="sw-programs">
    <div class="swiper-wrapper">
      @foreach ($programs as $key => [$name, $desc])
        <div class="swiper-slide !h-auto">
          <a href="{{ route('programs') }}" class="block h-full bg-white border border-stone-200 rounded-2xl p-6 hover:border-flame hover:shadow-md transition">
            <h3 class="font-serif text-2xl text-ink">{{ $name }}</h3>
            <p class="mt-3 text-stone-600">{{ $desc }}</p>
          </a>
        </div>
      @endforeach
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-5 pt-24">
  <div class="flex items-end justify-between mb-8">
    <h2 class="font-serif text-4xl text-ink">{{ __('site.latest') }}</h2>
    <a href="{{ route('announcements') }}" class="text-ember font-semibold hover:underline">{{ __('site.view_all') }}</a>
  </div>
  <div class="grid md:grid-cols-3 gap-5">
    @foreach (array_slice(trans('site.announcements'), 0, 3) as [$tag, $title, $body])
      <article class="bg-white border border-stone-200 rounded-2xl p-6" data-aos="fade-up">
        <span class="text-xs font-semibold text-ember">{{ $tag }}</span>
        <h3 class="font-serif text-xl text-ink mt-2">{{ $title }}</h3>
        <p class="mt-2 text-stone-600 text-sm">{{ $body }}</p>
      </article>
    @endforeach
  </div>
</section>

<section class="max-w-5xl mx-auto px-5 pt-24">
  <h2 class="font-serif text-4xl text-ink mb-8">{{ __('site.video_title') }}</h2>
  @include('partials.video', ['file' => 'campus-tour.mp4'])
</section>

<section class="max-w-6xl mx-auto px-5 pt-24">
  <div class="bg-ink text-white rounded-3xl p-10 md:p-14 flex flex-wrap items-center justify-between gap-6">
    <h2 class="font-serif text-3xl md:text-4xl max-w-xl">{{ __('site.hero_title') }}</h2>
    <a href="{{ config('site.apply_url') }}" target="_blank" rel="noopener" class="btn-light !px-8 !py-4">{{ __('site.apply_now') }}</a>
  </div>
</section>
@endsection

@push('scripts')
<script>makeSwiper('#sw-programs', { 700: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } });</script>
@endpush
