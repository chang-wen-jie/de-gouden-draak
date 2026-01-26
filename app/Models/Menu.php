<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'menunummer', 'menu_toevoeging', 'naam', 'beschrijving', 'price'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function setMenuToevoegingAttribute($value): void
    {
        $this->attributes['menu_toevoeging'] = $value
            ? Str::upper($value)
            : null;
    }
}
