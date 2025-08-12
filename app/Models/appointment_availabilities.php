<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class appointment_availabilities extends Model
{
    use HasFactory;

    protected $fillable = ['tailor_id', 'day', 'start_time', 'end_time', 'response_time'];

    /**
     * Relationship to the Tailor/User model.
     */
    public function tailor()
    {
        return $this->belongsTo(User::class, 'tailor_id');
    }
}
