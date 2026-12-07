# EECMY-CES Theological College: Laravel prototype

1. composer create-project laravel/laravel eecmycestc
2. Copy everything from this folder into eecmycestc/ (overwrite when asked).
3. cd eecmycestc
4. cp .env.example .env
5. php artisan key:generate
6. php artisan serve   then open http://localhost:8000

Pages: /en, /en/about, /en/programs, /en/admissions, /en/announcements, /en/donate, /en/contact
(replace en with am or om for Amharic / Afaan Oromo). Text lives in lang/*/site.php.
Apply buttons open the Google Form (APPLY_URL in .env).
Photos and videos load from the old site (MEDIA_BASE in .env). To use your own video files,
put them in public/videos/ (campus-tour.mp4, academics.mp4, testimonial.mp4); they are used first.
