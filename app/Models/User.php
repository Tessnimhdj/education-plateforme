<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'email',
        'phone',
        'niveau',
        'password',
        'wilaya_id',  // Ajoutez wilaya_id
        'commune_id', // Ajoutez commune_id
        'etablissement',
        'subscription_id',         //  إضافة  الاشتراك
        'subscription_expires_at', //   تاريخ انتهاء الاشتراك
        'receipt_path',
        'receipt_status'
   
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'subscription_expires_at' => 'datetime', //  تحويل تاريخ انتهاء الاشتراك إلى DateTime

    ];

    /**
     * Relation avec le modèle Wilaya.
     */
    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }

    /**
     * Relation avec le modèle Commune.
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function subscription()
{
    return $this->belongsTo(Subscription::class);
}

public function hasActiveSubscription(): bool
{
    return $this->subscription_expires_at && $this->subscription_expires_at->isFuture();
}

}
