<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

// #[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $guarded = [];

    public function mainpage()
    {
        return $this->hasMany(MainPage::class);
    }
    public function subpage()
    {
        return $this->hasMany(SubPage::class);
    }
    public function contact()
    {
        return $this->hasMany(Contact::class);
    }
    public function document()
    {
        return $this->hasMany(Document::class);
    }
    public function post()
    {
        return $this->hasMany(Post::class);
    }
    public function slider()
    {
        return $this->hasMany(Slider::class);
    }
    public function setting()
    {
        return $this->hasMany(Setting::class);
    }
    public function gallery()
    {
        return $this->hasMany(Gallerries::class);
    }

    public function orgChart()
    {
        return $this->hasMany(OrganizationChart::class);
    }
}
