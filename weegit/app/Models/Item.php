<?php
//stylussssssssssssssssssss
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';    // Specify the table name (optional if it matches the plural of the model name)

    protected $primaryKey = 'ItemID';    // Specify the primary key

    public $incrementing = false;    // Disable auto-incrementing (since ItemID is not an integer)

    protected $keyType = 'string';    // Specify the primary key type

    public $timestamps = false;    // Disable default timestamps (created_at, updated_at)

    protected $fillable = [    // Specify the fillable fields for mass assignment
        'ItemID',
        'FounderUserID',
        'FounderName',
        'ItemName',
        'Description',
        'Category',
        'Date',
        'Location',
        'Status',
        'Type',
        'Image1',
        'Image2',
    ];
}