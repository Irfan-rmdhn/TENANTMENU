<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mattiverse\Userstamps\Traits\Userstamps;

class Admin extends Model
{
    use Userstamps;

    protected $fillable = [
        'name',
        'phone',
        'address',
        'photo',
        'whatsapp_number',
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }
}
