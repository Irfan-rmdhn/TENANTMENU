<?php

namespace App\Models;

use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Database\Eloquent\Model;
use Mattiverse\Userstamps\Traits\Userstamps;

class Setting extends Model
{
    use Cachable;
    use Userstamps;

    protected $fillable = ['setting_key', 'setting_value', 'description'];

    public static function getSetting($key)
    {
        $setting = self::where('setting_key', $key)->first();

        return optional($setting)->setting_value;
    }
}
