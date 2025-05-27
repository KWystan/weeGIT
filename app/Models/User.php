<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class User extends Authenticatable
{
    protected $table = 'users';    // Specify the table name (optional if it matches the plural of the model name)

    protected $primaryKey = 'UserID';    // Specify the primary key

    public $incrementing = false;    // Disable auto-incrementing (since UserID is not an integer)

    protected $keyType = 'string';    // Specify the primary key type

    public $timestamps = false;    // Disable default timestamps (created_at, updated_at)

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

    protected $hidden = [    // If you want to use Laravel's built-in authentication, specify the password column
        'Password',
    ];

    public function getAuthPassword()    // If you want to use Laravel's built-in authentication, map the password column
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
}