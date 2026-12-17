<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function index(): Response
    {
        $content = <<<EOT
User-agent: *
Disallow: /admin
Disallow: /public/*
Allow: /

Sitemap: https://corddigital.com/en/sitemap.xml
Sitemap: https://corddigital.com/ar/sitemap.xml

# Content Signals (RFC draft-romm-aipref-contentsignals)
Content-Signal: ai-train=no, search=yes, ai-input=yes
EOT;

        return response($content, 200)
            ->header(Content-Type, text/plain);
    }
}
