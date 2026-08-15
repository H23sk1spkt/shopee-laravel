<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Histories extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'histories';

    protected $fillable = [
        'email',
        'phone',
        'name',
        'id_user',
        'price',
    ];

    public $timestamps = true;
}
