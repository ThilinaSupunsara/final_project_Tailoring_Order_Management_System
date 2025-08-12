<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization__Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'Preview_photo',
        'photo',
        'parts_Name',
        'Category_Name',
        'customization__items_id',
        'customization__categories_id',
        ];


        public function category()
        {
            return $this->belongsTo(Customization_Category::class, 'customization__categories_id');
        }

        public function customizations()
    {
        return $this->hasMany(Customizations::class);
    }

}
