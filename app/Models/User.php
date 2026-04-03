<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_name',
        'email',
        'password',
        'otp_verify',
        'status',
        'email_verified_at',
        'verified_at',
        'password',
        'profile_picture',
        'is_two_factor',
        'notification_status',
        'bio_metric',
        'affiliate_id',
        'campaign_code',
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
    ];


    protected $appends = [       
        'setup_profile','expiry_date'
    ];


     /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }


    public function plans(){
        return $this->hasOne('App\Models\SubscriptionPlan','plan_id', 'subscription_plan_id')->select('plan_id','name','duration','time_limit');
    }

    public function subscriptionPayments()
    {
        return $this->hasMany('App\Models\SubscriptionPayment', 'user_id', 'id');
    }

     // User Setup Profile
     public function getSetupProfileAttribute()
     {
        $userId = auth()->id()?auth()->id():0;
        if($userId > 0){
            $user_profile = User::where('id', $userId)->whereNotNull('user_name')->exists();

            if($user_profile){
                return 1;
            }else{
                return 0;
            }
        }else{
            return 0;
        }
     }

     public function getExpiryDateAttribute()
     {
        $userId = auth()->id()?auth()->id():0;
        if($userId > 0){
            $user_profile = SubscriptionPayment::where('user_id', $userId)->select('end_date')->orderByDesc('id')->first();
            if($user_profile){
                return $user_profile->end_date;
            }else{
                return null;
            }  
        }else{
            return null;
        }
     }

     public function promoCode(){
        return $this->hasMany("App\Models\PromoCode",'user_id','id');
     }

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class, 'affiliate_id', 'id');
    }





}
