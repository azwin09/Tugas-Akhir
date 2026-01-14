<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
    public function size(){
        return $this->belongsTo(Size::class,'size_id');
    }
    public function color(){
        return $this->belongsTo(Color::class,'color_id');
    }
    public function brand(){
        return $this->belongsTo(brand::class,'brand_id');
    }

    public function sizes() {
    return $this->hasMany(Size::class);
}
public function colors() {
    return $this->hasMany(Color::class);
}
}
