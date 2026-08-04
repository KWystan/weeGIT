<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $table = 'claimwgt';    // Specify the table name

    protected $primaryKey = 'ClaimID';     // Specify the primary key

    public $incrementing = false;    // Disable auto-incrementing (ClaimID is not an integer)

    protected $keyType = 'string';    // Specify the primary key type

    public $timestamps = false;    // Disable default timestamps (created_at, updated_at)

    protected $fillable = [    // Specify the fillable fields for mass assignment
        'ClaimID',
        'ItemID',
        'UserID',
        'ClaimDate',
        'ClaimTimestamp',
        'ClaimStatus',
        'ClaimerName',
        'Message',
    ];

    public function item()    // Define the relationship to the Item model
    {
        return $this->belongsTo(Item::class, 'ItemID', 'ItemID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'ItemID', 'ItemID');
    }
}