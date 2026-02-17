<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'nm_registrations';
    protected $primaryKey = 'nm_id';
    protected $fillable = [
        'nm_user_id',
        'nm_event_id',
    ];
    // Category hasMany Event
    public function events()
    {
        return $this->hasMany(Event::class, 'nm_category_id', 'nm_id');
    }
}