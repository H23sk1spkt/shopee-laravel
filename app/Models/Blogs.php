<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'image',
        'description',
        'content',
    ];
    public $timestamps = false;
}
