<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'city',
        'street',
        'house',
        'apartment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFullAttribute(): string
    {
        $str = $this->city . ', ул. ' . $this->street . ', д. ' . $this->house;
        if ($this->apartment) {
            $str .= ', кв. ' . $this->apartment;
        }
        return $str;
    }
}