<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\FilesRegistre;
use App\Notifications\NotificationEmailVerification;
use App\Notifications\NotificationResetPassword;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory;
    use Notifiable;
    use HasUuids;

    /**
     * Clé primaire UUID.
     */
    protected $primaryKey = 'uid';

    /**
     * La clé primaire n'est pas auto-incrémentée.
     */
    public $incrementing = false;

    /**
     * Type de la clé primaire.
     */
    protected $keyType = 'string';

    /**
     * Champs assignables en masse.
     */
    protected $fillable = [
        'nom',
        'prenom',
        'prenoms',
        'pronoms',
        'email',
        'bio',
        'address',
        'num_tel',
        'uid_carte_etu',
        'lang_pref',
        'date_naissance',
        'certifier',
        'RGPD',
        'password',
        'auth_mode',
        'id_photo',
        'profile_picture'
    ];

    /**
     * Champs cachés.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_naissance' => 'date',
            'certifier' => 'boolean',
            'RGPD' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Nom complet.
     */
    public function getNomCompletAttribute(): string
    {
        return trim(
            implode(' ', array_filter([
                $this->prenom,
                $this->nom,
            ]))
        );
    }

    public function reseauxSociaux()
    {
        return $this->belongsToMany(
            ReseauSocial::class,
            'user_reseaux_sociaux',
            'user_uid',
            'reseau_social_id'
        )->withPivot('url');
    }

    public function sites()
    {
        return $this->belongsToMany(
            Site::class,
            'user_sites',
            'user_uid',
            'site_id'
        );
    }

    public function profilePicture()
    {
        return $this->belongsTo(
            FilesRegistre::class,
            'profile_picture',
            'uid'
        );
    }

    public function idPhoto()
    {
        return $this->belongsTo(
            FilesRegistre::class,
            'id_photo',
            'uid'
        );
    }

    public function organizerWithinEntities(){
        return $this->belongsToMany(
            Entite::class,
            'roles',
            'user_uid',
            'entite_uid'
        );
    }
    public function notificationTokens(){
        return $this->hasMany(NotificationToken::class);
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new NotificationEmailVerification());
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new NotificationResetPassword($token));
    }

    public function userCards()
    {
        return $this->hasMany(UserCard::class, 'user_uid', 'uid');
    }


    public function userAcces()
    {
        return $this->belongsToMany(
            ControllerAcces::class,
            'user_acces',      // table pivot
            'user_uid',        // clé de User dans la pivot
            'controller_id',   // clé de ControllerAcces dans la pivot
            'uid',             // clé locale de User
            'id'               // clé locale de ControllerAcces
        )->withPivot('add_by_user')->withTimestamps();
    }
}
