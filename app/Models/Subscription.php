<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
