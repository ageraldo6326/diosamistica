<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('horoscope'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ];

        foreach (config('lecturas.services', []) as $service) {
            $urls[] = [
                'loc' => route('services.show', $service['slug']),
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
