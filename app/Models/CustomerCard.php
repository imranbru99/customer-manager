<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCard extends Model
{
    protected $table = 'customer_cards';

    protected $fillable = ['name', 'pays_by', 'promise', 'since'];

    protected $casts = ['since' => 'date'];
}
