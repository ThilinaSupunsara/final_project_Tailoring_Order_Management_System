<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class customizations extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customization__categories_id',
        'customization__items_id',
        'customization__parts_id',
        ];


        public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to the CustomizationCategory model
    public function category()
    {
        return $this->belongsTo(Customization_Category::class, 'customization__categories_id');
    }

    // Relationship to the CustomizationItem model
    public function item()
    {
        return $this->belongsTo(Customization_Item::class, 'customization__items_id');
    }

    // Relationship to the CustomizationPart model
    public function part()
    {
        return $this->belongsTo(Customization__Part::class, 'customization__parts_id');
    }
}
