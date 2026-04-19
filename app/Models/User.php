<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'identity_proof',
        'verification_status',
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected $deliveredOrdersCount = null;

    public function getLoyaltyRankAttribute()
    {
        if (is_null($this->deliveredOrdersCount)) {
            $this->deliveredOrdersCount = $this->orders()->where('status', 'delivered')->count();
        }

        if ($this->deliveredOrdersCount >= 11) return (object)['name' => 'Lower Bala Legend', 'color' => 'gold', 'level' => 4];
        if ($this->deliveredOrdersCount >= 6) return (object)['name' => 'Bakery Regular', 'color' => 'silver', 'level' => 3];
        if ($this->deliveredOrdersCount >= 3) return (object)['name' => 'Treat Explorer', 'color' => 'bronze', 'level' => 2];
        return (object)['name' => 'New Neighbor', 'color' => 'stone', 'level' => 1];
    }

    public function getLoyaltyProgressAttribute()
    {
        if (is_null($this->deliveredOrdersCount)) {
            $this->deliveredOrdersCount = $this->orders()->where('status', 'delivered')->count();
        }

        if ($this->deliveredOrdersCount >= 11) return 100;
        if ($this->deliveredOrdersCount >= 6) return (($this->deliveredOrdersCount - 6) / 5) * 100;
        if ($this->deliveredOrdersCount >= 3) return (($this->deliveredOrdersCount - 3) / 3) * 100;
        return ($this->deliveredOrdersCount / 3) * 100;
    }
}
