<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type'
    ];

    /**
     * Get the value attribute as the appropriate type
     */
    public function getValueAttribute($value)
    {
        $type = $this->attributes['type'] ?? 'text';
        
        switch ($type) {
            case 'boolean':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            case 'json':
                return json_decode($value, true);
            case 'integer':
                return (int) $value;
            case 'float':
            case 'double':
                return (float) $value;
            default:
                return $value;
        }
    }

    /**
     * Set the value attribute
     */
    public function setValueAttribute($value)
    {
        $type = $this->attributes['type'] ?? 'text';
        
        switch ($type) {
            case 'boolean':
                $this->attributes['value'] = $value ? 'true' : 'false';
                break;
            case 'json':
                $this->attributes['value'] = json_encode($value);
                break;
            default:
                $this->attributes['value'] = $value;
                break;
        }
    }

    /**
     * Static method to get a setting value
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Static method to set a setting value
     */
    public static function set($key, $value)
    {
        $setting = self::firstOrCreate(['key' => $key]);
        $setting->value = $value;
        $setting->save();
    }
}
