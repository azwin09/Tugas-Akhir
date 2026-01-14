<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    public function products(){
        return $this->hasMany(Product::class);
    }
    public function sizes(){
        return $this->hasMany(Size::class);
    }
    public function colors(){
        return $this->hasMany(Color::class);
    }

}
