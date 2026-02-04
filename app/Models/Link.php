<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;
use App\Models\User;

class Link extends Model
{
    protected $fillable = ['titre', 'url', 'categories_id', 'user_id'];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class ,'categories_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
