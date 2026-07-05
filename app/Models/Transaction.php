<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Transaction
 *
 * @mixin Builder
 * @method static Builder query()
 * @method static Builder where(string $column, $operator = null, $value = null, string $boolean = 'and')
 * @method static Builder whereIn(string $column, array $values, string $boolean = 'and', bool $not = false)
 * @method static Builder with($relations)
 * @method static Builder latest($column = null)
 * @method static Builder take(int $value)
 * @method static Builder count()
 * @method static Builder sum(string $column)
 */
class Transaction extends Model
{
    protected $fillable = [
        'event_id',
        'order_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'total_price',
        'status',
        'snap_token',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}

