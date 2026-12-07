@extends('layouts.app')
@section('title', __('site.nav.programs'))
@section('content')
@php
  $m = config('site.media');
  $guests = [
    ['Missionary Hynggin Lee', 'hynggen-lee', 'Paul Ministry coordinator in Ethiopia; part-time instructor in CES-TC'],
    ['Dr. Byung Park', 'dr-byung-park', 'Physician (MD), neurologist; MAGL, DGL candidate, Fuller Theological Seminary'],
    ['Professor Jaron Melin', 'professor-jaron-melin', 'Teaching on Empowering the Lutheran Identity'],
    ['Dr. Antoinette Williams', 'dr-antoinette-williams', 'Prayer Evangelism & Leadership Training, 2024 Training Campaign'],
    ['Dr. Christian Rata', 'dr-christian-rata', 'Holiness and Happiness in the Book of Psalms'],
    ['Dr. Son', 'dr-son', 'Neurosurgical expert; teaching on Whole Being & Wellness'],
    ['Professor Abjar Bahkou', 'professor-abjar-bahkou', 'Christian-Muslim Relationship in the Light of the Gospel, Spiritual Leadership Series 2026'],
  ];
@endphp
@include('partials.page-header', ['title' => __('site.nav.programs')])

<section class="max-w-6xl mx-auto px-5 pt-14">
  <p class="text-xl max-w-2xl text-stone-700">{{ __('site.hero_sub') }}</p>
  <div class="grid md:grid-cols-2 gap-5 mt-8">
    @foreach (trans('site.programs') as $key => [$name, $desc])
      <article class="bg-white border border-stone-200 rounded-2xl p-7 flex flex-col" data-aos="fade-up">
        <h2 class="font-serif text-2xl text-ink">{{ $name }}</h2>
        <p class="mt-3 text-stone-600 flex-1">{{ $desc }}</p>
        <a href="{{ config('site.apply_url') }}" target="_blank" rel="noopener" class="mt-5 text-ember font-semibold hover:underline">{{ __('site.learn_more') }}</a>
      </article>
    @endforeach
  </div>
</section>

<section class="max-w-5xl mx-auto px-5 pt-20">
  <h2 class="font-serif text-4xl text-ink mb-8">{{ __('site.academics_video') }}</h2>
  @include('partials.video', ['file' => 'academics.mp4'])
</section>

<section class="max-w-6xl mx-auto px-5 pt-20">
  <h2 class="font-serif text-4xl text-ink mb-8">{{ __('site.guests_title') }}</h2>
  <div class="swiper" id="sw-guests">
    <div class="swiper-wrapper">
      @foreach ($guests as [$name, $img, $topic])
        <div class="swiper-slide">
          <img src="{{ $m }}/images/{{ $img }}.jpeg" alt="{{ $name }}" loading="lazy" onerror="this.style.visibility='hidden'" class="w-full aspect-square object-cover rounded-2xl bg-stone-200">
          <p class="font-medium mt-3">{{ $name }}</p>
          <p class="text-sm text-stone-500">{{ $topic }}</p>
        </div>
      @endforeach
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>
@endsection

@push('scripts')
<script>makeSwiper('#sw-guests', { 520: { slidesPerView: 2 }, 800: { slidesPerView: 3 }, 1100: { slidesPerView: 4 } });</script>
@endpush
