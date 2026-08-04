<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signup extends Model
{
    protected $table = 'signup';
    protected $primaryKey = 'UserID';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'UserID', 'FullName', 'Email', 'Username', 'Password'
    ];

    // Method to get the current database name
    public static function getDatabaseName()
    {
        return (new static)->getConnection()->getDatabaseName();
    }
}