<?php

use Illuminate\Support\Facades\Storage;
use Tests\Fixtures\FakeSeoableModel;

it('reads switches that were stored as null as off', function () {
    $record = new FakeSeoableModel(['title' => 'My Page', 'seo' => ['noindex' => null, 'nofollow' => null]]);

    expect($record->getNoindex())->toBeFalse()
        ->and($record->getNofollow())->toBeFalse()
        ->and($record->getSeoRobots())->toBe('')
        ->and($record->shouldBeInSitemap())->toBeTrue();
});

it('links to an uploaded image on the disk it was uploaded to', function () {
    config(['filesystems.disks.public.url' => 'https://cdn.example.com/storage']);
    Storage::forgetDisk('public');

    $record = new FakeSeoableModel(['seo' => ['og_image' => 'social-images/og.jpg']]);

    expect($record->getSeoOgImage()->url)->toBe('https://cdn.example.com/storage/social-images/og.jpg');
});

it('makes the link to an uploaded image absolute when the disk has a relative url', function () {
    config(['filesystems.disks.public.url' => '/storage']);
    Storage::forgetDisk('public');

    $record = new FakeSeoableModel(['seo' => ['og_image' => 'social-images/og.jpg']]);

    expect($record->getSeoOgImage()->url)->toBe(url('storage/social-images/og.jpg'));
});

it('leaves an image that is already an address alone', function (string $image, string $expected) {
    $record = new FakeSeoableModel(['seo' => ['og_image' => $image]]);

    expect($record->getSeoOgImage()->url)->toBe($expected);
})->with([
    'absolute' => ['https://example.com/og.jpg', 'https://example.com/og.jpg'],
    'from the root' => ['/images/og.jpg', 'http://localhost/images/og.jpg'],
]);
