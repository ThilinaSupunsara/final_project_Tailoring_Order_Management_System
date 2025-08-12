<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'customer_id',
        'tailor_id',
        'subject',
        'DesignPreference',
        'FabriTtype',
        'Quantity',
        'Age',
        'file',
        'feedback',
        'status',
        'Customization_Item_Id',
        ];


}
