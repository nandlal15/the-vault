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
        // 'follower_count',
        // 'following_count',
        // 'follow_status',
        // 'like_count',
        'setup_profile'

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

    // User Follower Count
    // public function getFollowerCountAttribute()
    // {
    //     $total = Follower::where('follower_id',$this->id)-> groupBy('follower_id')
    //     ->selectRaw('count(*) as count')->pluck('count');
    //     return (count($total) > 0) ? $total[0] : 0;
    // }

     // User Following Count
     // public function getFollowingCountAttribute()
     // {
     //     $total = Follower::where('following_id',$this->id)-> groupBy('following_id')
     //     ->selectRaw('count(*) as count')->pluck('count');
     //     return (count($total) > 0) ? $total[0] : 0;
     // }

     // likes the user posts.
     // public function getLikeCountAttribute()
     // {
     //    $userId = auth()->id()?auth()->id():0;

     //    $post_id = Post::where('user_id',$userId)->pluck('id')->Toarray();
     //    $total=Like::whereIn('post_id',$post_id)->count();
     //    // dd($total);
     //    //return $total->isEmpty() ? 0 : $total->sum();
     //    return $total;
     // }

     // User Following Status
     // public function getFollowStatusAttribute()
     // {
     //    $userId = auth()->id()?auth()->id():0;

     //    $follow_status = Follower::where('following_id',$userId)->where('follower_id',$this->id)->first();
     //    if($follow_status){
     //        return 1;
     //    }else{
     //        return 0;
     //    }
     // }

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





}
