<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'nm_categories';
    protected $primaryKey = 'nm_id';
    protected $fillable = [
        'nm_name',
    ];
    // Category hasMany Event
    public function events()
    {
        return $this->hasMany(Event::class, 'nm_category_id', 'nm_id');
    }
}

