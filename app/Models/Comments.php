<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    use HasFactory;
    // nên giữ để seeding và testing sẽ cân

    protected $table = 'comments';

    protected $fillable = [
        'cmt',
        'id_blog',
        'id_user',
        'name',
        'avatar',
        'level'
    ];

    public $timestamps = true;
}
