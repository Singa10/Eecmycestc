@extends('layouts.app')
@section('title', __('site.nav.contact'))
@section('content')
@include('partials.page-header', ['title' => __('site.contact_title')])
<section class="max-w-6xl mx-auto px-5 pt-14 grid md:grid-cols-2 gap-10">
  <div class="space-y-6">
    @foreach ([['address_label', __('site.address')], ['phone_label', config('site.phone')], ['email_label', config('site.email')]] as [$k, $v])
      <div data-aos="fade-up"><p class="text-sm text-stone-500">{{ __('site.' . $k) }}</p><p class="text-lg font-medium">{{ $v }}</p></div>
    @endforeach
    <a href="https://www.facebook.com/share/1Hx2Tmkemj/" target="_blank" rel="noopener" class="btn">{{ __('site.follow') }}</a>
  </div>
  <iframe title="Map" loading="lazy" class="w-full h-80 rounded-2xl border-0" src="https://maps.google.com/maps?q=EECMY-CES%20Theological%20College%20Addis%20Ababa&output=embed"></iframe>
</section>
@endsection
