@extends('layouts.app')
@section('title', __('site.nav.about'))
@section('content')
@php
  $m = config('site.media');
  $roles = trans('site.roles') + ['distance' => __('site.role_distance'), 'accountant' => __('site.role_accountant'), 'registrar' => __('site.role_registrar')];
  $leaders = [
    ['Rev. Paul Persson', 'founder', 'rev-paul-persson'], ['Rev. Dr. Burkhard Peter', 'first_principal', 'rev-dr-burkhard-peter'],
    ['Rev. Feleke Tebebu', 'ces_president', 'feleke-tebebu'], ['Rev. Habtamu Bula', 'gen_secretary', 'rev-habtamu-bula'],
    ['Wondwossen Negussie', 'principal', 'wondwosen-nigussie'], ['Ev. Oliyad Eliyas', 'dean', 'ev-oliyad-eliyas'],
    ['Ev. Tena Setew', 'distance', 'ev-tena-setew'], ['Roza Kider', 'accountant', 'roza-kider'],
    ['Asnakech Laramo', 'registrar', 'asnakech-laramo'], ['Sisay Fikadu', 'registrar', 'sisay-fikadu'],
  ];
@endphp
@include('partials.page-header', ['title' => __('site.nav.about')])

<section class="max-w-6xl mx-auto px-5 pt-16 grid md:grid-cols-2 gap-10">
  <div data-aos="fade-up"><h2 class="font-serif text-3xl text-ink">{{ __('site.mission_title') }}</h2><p class="mt-3 leading-relaxed text-stone-700">{{ __('site.mission_text') }}</p></div>
  <div data-aos="fade-up"><h2 class="font-serif text-3xl text-ink">{{ __('site.vision_title') }}</h2><p class="mt-3 leading-relaxed text-stone-700">{{ __('site.vision_text') }}</p></div>
</section>

<section class="max-w-6xl mx-auto px-5 pt-16">
  <h2 class="font-serif text-3xl text-ink mb-6">{{ __('site.values_title') }}</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach (trans('site.values') as [$t, $d])
      <div class="bg-white border border-stone-200 rounded-2xl p-5 border-t-4 border-t-flame" data-aos="fade-up">
        <h3 class="font-serif text-xl text-ink">{{ $t }}</h3><p class="mt-2 text-sm text-stone-600">{{ $d }}</p>
      </div>
    @endforeach
  </div>
</section>

<section class="max-w-6xl mx-auto px-5 pt-20">
  <h2 class="font-serif text-4xl text-ink mb-8">{{ __('site.leaders_title') }}</h2>
  <div class="swiper" id="sw-leaders">
    <div class="swiper-wrapper">
      @foreach ($leaders as [$name, $role, $img])
        <div class="swiper-slide">
          <img src="{{ $m }}/images/{{ $img }}.jpeg" alt="{{ $name }}" loading="lazy" onerror="this.style.visibility='hidden'" class="w-full aspect-[4/5] object-cover rounded-2xl bg-stone-200">
          <p class="font-serif text-xl text-ink mt-3">{{ $name }}</p>
          <p class="text-sm text-stone-500">{{ $roles[$role] }}</p>
        </div>
      @endforeach
    </div>
    <div class="swiper-pagination"></div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-5 pt-16 grid md:grid-cols-2 gap-10">
  <div data-aos="fade-up"><h2 class="font-serif text-3xl text-ink">{{ __('site.accreditation_title') }}</h2><p class="mt-3 leading-relaxed text-stone-700">{{ __('site.accreditation_text') }}</p></div>
  <div data-aos="fade-up"><h2 class="font-serif text-3xl text-ink">{{ __('site.achievement_title') }}</h2><p class="mt-3 leading-relaxed text-stone-700">{{ __('site.achievement_text') }}</p></div>
</section>
@endsection

@push('scripts')
<script>makeSwiper('#sw-leaders', { 520: { slidesPerView: 2 }, 800: { slidesPerView: 3 }, 1024: { slidesPerView: 4 }, 1280: { slidesPerView: 5 } });</script>
@endpush
