<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'appointment_id',
        'customer_id',
        'tailor_id',
        'Updates',
        'subject',
        'Payment_Method',
        'DeliveryDate',
        'status'

        ];
}
