<?php

use Illuminate\Support\Facades\Route;
use VanOns\FilamentSeo\Maps\FallbackMap;

it('keeps the page number in the canonical', function (string $uri, string $canonical) {
    Route::get('news', fn () => (new FallbackMap())->getSeoCanonical());

    expect($this->get($uri)->getContent())->toBe($canonical);
})->with([
    'without a page' => ['news', 'http://localhost/news'],
    'first page' => ['news?page=1', 'http://localhost/news'],
    'later page' => ['news?page=2&utm_source=mail', 'http://localhost/news?page=2'],
]);

it('does not take a route parameter for a query parameter', function () {
    Route::get('{page}', fn (string $page) => (new FallbackMap())->getSeoCanonical());

    expect($this->get('contact')->getContent())->toBe('http://localhost/contact');
});
