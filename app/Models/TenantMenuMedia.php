<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantMenuMedia extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'tenant_id',
        'tenant_menu_id',
        'path',
        'is_enabled'
    ];

    public function menu()
    {
        return $this->belongsTo(TenantMenu::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
