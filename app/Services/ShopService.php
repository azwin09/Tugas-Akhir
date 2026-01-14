<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Size;
use App\Models\Color;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopService
{
    public function getProductDetails($product_slug)
    {
        $product = Product::where('slug', $product_slug)->first();
        $size = Size::where('product_id', $product->id)->get();
        $color = Color::where('product_id', $product->id)->get();
        $related_products = Product::where('slug', '<>', $product_slug)->take(8)->get();

        return [
            'product' => $product,
            'sizes' => $size,
            'colors' => $color,
            'related_products' => $related_products
        ];
    }

    public function getProducts(Request $request)
    {
        $size = $request->query('size', 12);
        $order = $request->query('order', -1);
        $f_brands = $request->query('brands', '');
        $f_categories = $request->query('categories', '');
        $min_price = $request->query('min', 1);
        $max_price = $request->query('max', 500);

        // Determine sorting column and order
        $orderMapping = [
            1 => ['created_at', 'DESC'],
            2 => ['created_at', 'ASC'],
            3 => ['sale_price', 'ASC'],
            4 => ['sale_price', 'DESC'],
        ];
        [$o_column, $o_order] = $orderMapping[$order] ?? ['id', 'DESC'];

        $brands = Brand::orderBy('name', 'ASC')->get();
        $categories = Category::orderBy('name', 'ASC')->get();

        $products = Product::query();

        if (!empty($f_brands)) {
            $products->whereIn('brand_id', explode(',', $f_brands));
        }

        if (!empty($f_categories)) {
            $products->whereIn('category_id', explode(',', $f_categories));
        }

        $products->where(function ($query) use ($min_price, $max_price) {
            $query->whereBetween('regular_price', [$min_price, $max_price])
                ->orWhereBetween('sale_price', [$min_price, $max_price]);
        });

        $products = $products->orderBy($o_column, $o_order)
            ->paginate($size);


        return compact('products', 'size', 'order', 'brands', 'f_brands', 'categories', 'f_categories', 'min_price', 'max_price');
    }
}
