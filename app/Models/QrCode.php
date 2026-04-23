<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'destination_url',
        'type',
        'is_active',
        'schedules',
    ];

    protected $casts = [
        'schedules' => 'array',
    ];

    public function getCurrentUrl()
    {
        if ($this->schedules) {
            $hour = now()->hour;
            foreach ($this->schedules as $schedule) {
                if ($hour >= $schedule['start'] && $hour < $schedule['end']) {
                    return $schedule['url'];
                }
            }
        }
        return $this->destination_url;
    }
    public function menuItems()
{
    return $this->hasMany(MenuItem::class);
}
}