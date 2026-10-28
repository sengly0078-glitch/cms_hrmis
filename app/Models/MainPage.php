<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainPage extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subpage()
    {
        return $this->hasMany(SubPage::class, 'main_page_id', 'id');
    }

    public function post(){
        return $this->hasMany(Post::class);
    }
}
