<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermanentAddress extends Model
{
    //
    protected $table = 'PermanentAddress';


    protected $fillable = [
        'address1',
        'address2',
        'city',
        'state',
        'zipcode',
        'country',
        'user_id'

    ];

    public function user(): BelongsTo
    {

        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
