<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'categories';

    protected $fillable = [
        'title'
    ];
    public $timestamps = false;
}
