<?php

namespace App\Services;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class SizeService
{
    public function getAllSizes()
    {
        return Size::orderBy("id", "desc")->paginate(10);
    }
    public function getSizeById($id)
    {
        return Size::find($id);
    }

     public function getProduct()
    {
        return [
            'products' => \App\Models\Product::select('id', 'name')->orderBy('name')->get(),
        ];
    }
    public function storeSize(Request $request)
    {
        $request->validate([
            'name' => 'required' ,
            'product_id' => 'required',
        ]);

        $size = new Size();
        $size->name = $request->name;
        $size->product_id = $request->product_id;


        $size->save();
        return $size;
    }

    public function updateSize(Request $request, $id)
    {
        $request->validate([
            'name' => 'required' ,
            'product_id' => 'required',
        ]);

        $size = Size::findOrFail($id);
        $size->name = $request->name;
        $size->product_id = $request->product_id;

        $size->save();
        return $size;
    }

    public function deleteSize($color_id)
    {
        $size = Size::findOrFail($color_id);

        $size->delete();
    }
}
