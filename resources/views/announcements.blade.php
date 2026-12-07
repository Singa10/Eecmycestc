@extends('layouts.app')
@section('title', __('site.nav.announcements'))
@section('content')
@include('partials.page-header', ['title' => __('site.nav.announcements')])
<section class="max-w-4xl mx-auto px-5 pt-14 space-y-5">
  @foreach (trans('site.announcements') as [$tag, $title, $body])
    <article class="bg-white border border-stone-200 border-l-4 border-l-flame rounded-2xl p-7" data-aos="fade-up">
      <span class="text-xs font-semibold text-ember">{{ $tag }}</span>
      <h2 class="font-serif text-2xl text-ink mt-1">{{ $title }}</h2>
      <p class="mt-2 text-stone-600">{{ $body }}</p>
    </article>
  @endforeach
</section>
@endsection
