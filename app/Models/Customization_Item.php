<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization_Item extends Model
{
    use HasFactory;
    protected $fillable = [
        'Item_Name',
        'status',
        'photo',
        ];

        public function customizations()
    {
        return $this->hasMany(Customizations::class);
    }
}
