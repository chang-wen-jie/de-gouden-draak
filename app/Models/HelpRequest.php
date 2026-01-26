<?php

namespace App\Models;

use App\Enums\HelpRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpRequest extends Model
{
    protected $fillable = ['table_id', 'status'];
    protected $casts = [
        'status' => HelpRequestStatus::class,
    ];

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }
}
