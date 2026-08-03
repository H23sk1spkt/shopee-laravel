<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Countries extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'countries';

    protected $fillable = [
        'title'
    ];

    public $timestamps = false;
}
