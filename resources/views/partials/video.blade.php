@php
  $src = file_exists(public_path('videos/' . $file)) ? asset('videos/' . $file) : config('site.media') . '/videos/' . $file;
@endphp
<div class="vid relative rounded-2xl overflow-hidden shadow-lg bg-ink">
  <video controls preload="metadata" playsinline poster="{{ config('site.media') }}/images/image2.jpeg" class="w-full aspect-video bg-black">
    <source src="{{ $src }}" type="video/mp4" onerror="this.closest('.vid').classList.add('failed')">
  </video>
  <div class="fallback hidden absolute inset-0 flex-col items-center justify-center gap-4 bg-ink/90 text-white text-center p-6">
    <p>{{ __('site.video_fail') }}</p>
    <a href="{{ $src }}" target="_blank" rel="noopener" class="btn-light">{{ __('site.video_open') }}</a>
  </div>
</div>
