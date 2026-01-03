<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    //
    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'password',
        'dob',
        'phone',
        'gender'
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class, 'user_id', 'id');
    }

    public function permanent()
    {
        return $this->hasMany(PermanentAddress::class, 'user_id', 'id');
    }
}
