<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipPackage extends Model
{
    protected $fillable = [
        'name',
        'member_type',
        'duration_month',
        'price',
        'is_active'
    ];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }
}

