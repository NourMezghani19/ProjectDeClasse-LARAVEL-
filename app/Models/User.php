<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'nm_users';
    protected $primaryKey = 'nm_id';

    protected $fillable = [
        'nm_name',
        'nm_email',
        'nm_password',
        'nm_role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'nm_password',
        
    ];
    // User belongsToMany Event (via Registration)
    public function events()
    {
        return $this->belongsToMany(
            Event::class,
            'nm_registrations',
            'nm_user_id',
            'nm_event_id'
        )->withTimestamps();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    //pour cette methode, on utilise le nouveau format de cast "hashed" pour le mot de passe car on a un champ personnalisé nm_password 
    //si on utilisait le format ancien 'password' on n'a pas obligation de faire le hashage 
    // manuellement avant de sauvegarder l'utilisateur car il est deja hashé automatiquement
    protected function casts(): array
    {
        return [
            'nm_password' => 'hashed',
        ];
    }
    // App/Models/User.php

    public function getAuthPassword()//permet de spécifier quel champ de la table utilisateur doit être utilisé comme mot de passe pour l'authentification car on a un champ personnalisé nm_password pas password
    {
        return $this->nm_password;
    }
}
