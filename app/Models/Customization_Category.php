<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization_Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo',
        'Category_Name',
        'customization__items_id',
        ];

        public function parts()
    {
        return $this->hasMany(Customization__Part::class, 'customization__categories_id');
    }
    public function customizations()
    {
        return $this->hasMany(Customizations::class);
    }
}
