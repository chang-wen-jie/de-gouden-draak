<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_id', 'amount', 'price', 'comment'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function getFrequentComments($query)
    {
        return $query
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->select(
                DB::raw('LOWER(comment) as comment'),
                DB::raw('count(*) as total')
            )
            ->groupBy(DB::raw('LOWER(comment)'))
            ->orderByDesc('total');
    }
}
