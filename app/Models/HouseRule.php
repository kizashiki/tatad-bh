<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseRule extends Model
{
    protected $fillable = ['title', 'body', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }
}
