<?php

namespace Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use VanOns\FilamentSeo\Concerns\HasSeoFields;
use VanOns\FilamentSeo\Contracts\Seoable;

class FakeSeoableModel extends Model implements Seoable
{
    use HasSeoFields;

    protected $guarded = [];

    protected $casts = ['seo' => 'array'];

    public function url(): ?string
    {
        return url('page');
    }
}
