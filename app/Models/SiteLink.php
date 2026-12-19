<?php

namespace App\Models;

use Database\Factories\SiteLinkFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteLink extends Model
{
    /** @use HasFactory<SiteLinkFactory> */
    use HasFactory;

    protected $fillable = [
        'label',
        'url',
        'category',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
