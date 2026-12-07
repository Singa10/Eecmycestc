<?php

return [
    // The Apply buttons open the college's existing Google Form.
    'apply_url' => env('APPLY_URL', 'https://forms.gle/oGEckmWkJY7ZepBF8'),
    // Old site is used for images/videos while prototyping.
    // After downloading them into public/images and public/videos, set MEDIA_BASE= (empty).
    'media' => env('MEDIA_BASE', 'https://eecmycestc.org'),
    'email' => env('CONTACT_EMAIL', 'info@eecmycestc.org'),
    'phone' => '+251 966 024248',
];
