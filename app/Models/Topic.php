<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    /**
     * Mass assignable attributes (table fields)
     *
     */
    protected $fillable = [
        'name',
        'description',
        'available',

    ];

    /**
     * hidden from serialsation attributes (fields)
     */
    protected $hidden = [];

    /**
     * attribute (type) casting
     *
     */
    protected function casts(): array{
        return [];
    }
}
