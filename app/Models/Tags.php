<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Link;
use App\Models\User;
class Tag extends Model
{
    protected $fillable = [
        'name',
        'user_id'
    ];

    public function links()
    {
        return $this->belongsToMany(Link::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);

    }
}
