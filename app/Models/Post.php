<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mainpage()
    {
        return $this->belongsTo(MainPage::class, 'main_page_id');
    }

    public function subpage()
    {
        return $this->belongsTo(SubPage::class, 'sub_page_id');
    }
}
