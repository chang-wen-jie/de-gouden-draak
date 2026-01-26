<?php

namespace App\Models;

use App\Enums\TableStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    use HasFactory;

    protected $fillable = ['table_number', 'status'];

    // Cast the string in the database ('free') to the Enum class automatically
    protected $casts = [
        'status' => TableStatus::class,
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
