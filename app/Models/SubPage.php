<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubPage extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function mainpage()
    {
        return $this->belongsTo(MainPage::class, 'main_page_id', 'id');
    }

    public function document()
    {
        return $this->hasMany(Document::class);
    }
}
