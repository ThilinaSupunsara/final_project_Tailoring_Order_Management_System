<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

        protected $fillable = [
            'order_id',
            'customer_id',
            'tailor_id',
            'feedback',
            'rating',
            'photo',
        ];


        public function customer()
        {
            return $this->belongsTo(User::class, 'customer_id');
        }
        public function tailor()
        {
            return $this->belongsTo(User::class, 'tailor_id');
        }
}
