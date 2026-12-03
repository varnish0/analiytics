<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'event',
    'user_id',
    'session_id',
    'trackable_type',
    'trackable_id',
    'metadata',
    'url',
    'referrer',
    'ip_address',
    'user_agent',
])]
class Analytic extends Model
{
    public const UPDATED_AT = null;

    public const EVENT_PAGE_VIEW = 'page_view';
    public const EVENT_PRODUCT_IMPRESSION = 'product_impression';
    public const EVENT_PRODUCT_VIEW = 'product_view';
    public const EVENT_CATEGORY_VIEW = 'category_view';
    public const EVENT_SEARCH = 'search';
    public const EVENT_SEARCH_NO_RESULTS = 'search_no_results';
    public const EVENT_ADD_TO_CART = 'add_to_cart';
    public const EVENT_REMOVE_FROM_CART = 'remove_from_cart';
    public const EVENT_CHECKOUT_START = 'checkout_start';
    public const EVENT_PURCHASE = 'purchase';
    public const EVENT_CLICK = 'click';

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trackable(): MorphTo
    {
        return $this->morphTo();
    }
}
