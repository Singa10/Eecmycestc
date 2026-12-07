@extends('layouts.app')
@section('title', __('site.nav.admissions'))
@section('content')
@include('partials.page-header', ['title' => __('site.nav.admissions')])
<section class="max-w-4xl mx-auto px-5 pt-14">
  <p class="text-xl leading-relaxed text-stone-700">{{ __('site.admissions_text') }}</p>
  <h2 class="font-serif text-3xl text-ink mt-10">{{ __('site.modes_title') }}</h2>
  <div class="flex flex-wrap gap-3 mt-4">
    @foreach (trans('site.programs') as [$name])
      <span class="bg-white border border-stone-200 rounded-full px-4 py-2 text-sm font-medium">{{ $name }}</span>
    @endforeach
  </div>
  <div class="mt-10 bg-ink text-white rounded-3xl p-8 md:p-10 flex flex-wrap items-center justify-between gap-5">
    <p class="font-serif text-2xl max-w-md">{{ __('site.apply_text') }}</p>
    <a href="{{ config('site.apply_url') }}" target="_blank" rel="noopener" class="btn-light !px-8 !py-4">{{ __('site.apply_now') }}</a>
  </div>
  <h2 class="font-serif text-3xl text-ink mt-16">{{ __('site.testimonials_title') }}</h2>
  <p class="mt-2 mb-6 text-stone-600">{{ __('site.testimonials_text') }}</p>
  @include('partials.video', ['file' => 'testimonial.mp4'])
</section>
@endsection
