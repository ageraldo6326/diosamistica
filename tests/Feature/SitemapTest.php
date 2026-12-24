<?php

it('returns an XML sitemap with public pages and reading services', function () {
    $response = $this->get(route('sitemap'));

    $response
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false)
        ->assertSee('<loc>'.route('home').'</loc>', false)
        ->assertSee('<loc>'.route('horoscope').'</loc>', false)
        ->assertSee('<loc>'.route('services.show', 'general').'</loc>', false)
        ->assertSee('<loc>'.route('services.show', 'una-pregunta').'</loc>', false)
        ->assertSee('<loc>'.route('services.show', 'emergencia').'</loc>', false)
        ->assertDontSee('<loc>'.route('dashboard').'</loc>', false)
        ->assertDontSee('/login', false);
});
