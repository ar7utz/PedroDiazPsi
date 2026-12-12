<?php

use App\Support\SiteContent;

if (! function_exists('content')) {
    function content(string $key, mixed $default = null): mixed
    {
        return app(SiteContent::class)->value($key, $default);
    }
}

if (! function_exists('content_image')) {
    function content_image(string $key): string
    {
        return app(SiteContent::class)->image($key);
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(): string
    {
        $phone = (string) preg_replace('/\D+/', '', (string) content('contato.phone'));

        if ($phone === '') {
            return (string) config('site.whats');
        }

        if (! str_starts_with($phone, '55')) {
            $phone = '55'.$phone;
        }

        return "https://wa.me/$phone";
    }
}
