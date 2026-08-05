<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class User extends Authenticatable implements CanResetPasswordContract
{
    use Notifiable, CanResetPassword;

    protected $table = 'userswgt';
    protected $primaryKey = 'UserID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [    // Specify fillable fields for mass assignment
        'UserID',
        'Username',
        'Password',
        'FirstName',
        'LastName',
        'ContactNumber',
        'Email',
        'UserType',
        'CreatedAt',
    ];

    protected $hidden = [
        'Password',
    ];

    public function getAuthPassword()
    {
        return $this->Password;
    }

    // Accessor for lowercase 'email'
    public function getEmailAttribute()
    {
        return $this->attributes['Email'];
    }

    // For password reset notifications
    public function getEmailForPasswordReset()
    {
        return $this->email; // use the accessor, not $this->Email
    }
    
    // Relationship: User has many Claims
    public function claims()
    {
        return $this->hasMany(Claim::class, 'UserID', 'UserID');
    }
}