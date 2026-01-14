<?php

namespace App\Services;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class ColorService
{
    public function getAllColors()
    {
        return Color::orderBy("id", "desc")->paginate(10);
    }
    public function getColorById($id)
    {
        return Color::find($id);
    }

     public function getProduct()
    {
        return [
            'products' => \App\Models\Product::select('id', 'name')->orderBy('name')->get(),
        ];
    }
    public function storeColor(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'product_id' => 'required',
        ]);

        $color = new Color();
        $color->name = $request->name;
        $color->product_id = $request->product_id;


        $color->save();
        return $color;
    }

    public function updateColor(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'product_id' => 'required',
        ]);

        $color = Color::findOrFail($id);
        $color->name = $request->name;
         $color->product_id = $request->product_id;

        $color->save();
        return $color;
    }

    public function deleteColor($color_id)
    {
        $color = Color::findOrFail($color_id);

        $color->delete();
    }
}
