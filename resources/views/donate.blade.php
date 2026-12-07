@extends('layouts.app')
@section('title', __('site.nav.donate'))
@section('content')
@php $banks = [['Berhan Bank S.C', '2651970015034'], ['Commercial Bank of Ethiopia', '1000008173568']]; @endphp
@include('partials.page-header', ['title' => __('site.donate_title')])
<section class="max-w-4xl mx-auto px-5 pt-14">
  <p class="text-xl text-stone-700 max-w-2xl">{{ __('site.donate_text') }}</p>
  <div class="grid md:grid-cols-2 gap-5 mt-8">
    @foreach ($banks as [$bank, $acc])
      <div class="bg-white border border-stone-200 border-t-4 border-t-flame rounded-2xl p-6" data-aos="fade-up">
        <p class="font-serif text-2xl text-ink">{{ $bank }}</p>
        <p class="text-sm text-stone-500 mt-4">{{ __('site.beneficiary') }}</p>
        <p class="font-medium">EECMY-CES-TC</p>
        <p class="text-sm text-stone-500 mt-3">{{ __('site.account') }}</p>
        <div class="flex items-center gap-3">
          <p class="font-medium tracking-wide">{{ $acc }}</p>
          <button type="button" data-copy="{{ $acc }}" class="text-xs border border-ink text-ink px-3 py-1 rounded-full hover:bg-ink hover:text-white">{{ __('site.copy') }}</button>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('[data-copy]').forEach(b => b.addEventListener('click', () => {
    navigator.clipboard.writeText(b.dataset.copy);
    const t = b.textContent; b.textContent = '✓'; setTimeout(() => b.textContent = t, 1200);
  }));
</script>
@endpush
