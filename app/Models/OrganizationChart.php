<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationChart extends Model
{
    protected $guarded = [];

    // ទំនាក់ទំនងជាមួយមន្ត្រីថ្នាក់លើ (Supervisor / Parent)
    public function parent()
    {
        return $this->belongsTo(OrganizationChart::class, 'parent_id');
    }

    // ទំនាក់ទំនងជាមួយមន្ត្រីក្រោមឱវាទ (Subordinates / Children)
    public function children()
    {
        return $this->hasMany(OrganizationChart::class, 'parent_id')->orderBy('order');
    }

    // ទំនាក់ទំនងជាមួយ User ក្នុងប្រព័ន្ធ (បើមាន)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
