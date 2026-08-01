<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'rates';

    protected $fillable = [
        'rate',
        'id_blog',
        'id_user',
    ];

    public $timestamps = true;
}
