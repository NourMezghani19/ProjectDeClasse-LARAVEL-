<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;
class Event extends Model
{

    protected $table = 'nm_events';
    protected $primaryKey = 'nm_id';
    protected $fillable = [
        'nm_title',
        'nm_description',
        'nm_start_date',
        'nm_end_date',
        'nm_place',
        'nm_price',
        'nm_category_id',
        'nm_capacity',
        'nm_image',
        'nm_is_free',
    ];
    // Event belongsTo Categorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'nm_category_id', 'nm_id');
    }

    // Event hasMany Registration
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'nm_event_id');
    }

    // Event belongsToMany User (via Registration)
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'nm_registrations',
            'nm_event_id',
            'nm_user_id'
        )->withTimestamps();
    }
    //Quand tu lis ces champs depuis la base, traite-les comme des dates/objets DateTime, pas comme de simples chaînes de caractères
    protected $casts = [
        'nm_start_date' => 'datetime', 
        'nm_end_date' => 'datetime',
    ];
    

}