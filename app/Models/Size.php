<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{

     protected $fillable = ['product_id', 'name'];
    public function product() {
        return $this->belongsTo(Product::class);
    }

    use HasFactory;
    public function products(){
        return $this->hasMany(related: Product::class);
        
    }
     public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
}
