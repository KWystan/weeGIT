<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messageswgt';            // Table name
    protected $primaryKey = 'MessageID';     // Primary key

    public $incrementing = false;             // MessageID is a string, so disable auto-increment
    protected $keyType = 'string';            // Primary key type is string

    public $timestamps = false;                // Disable Laravel timestamps (created_at, updated_at)

    protected $fillable = [
        'MessageID',
        'UserID',
        'ReceiverUserID',
        'MessageContent',
        'TimeStamp',
        'ClaimID',
    ];

    // Relationship: sender user
    public function sender()
    {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    // Relationship: receiver user
    public function receiver()
    {
        return $this->belongsTo(User::class, 'ReceiverUserID', 'UserID');
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class, 'ClaimID', 'ClaimID');
    }
}
