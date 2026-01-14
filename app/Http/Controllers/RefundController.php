<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RefundController extends Controller
{
 

public function updateStatus(Request $request, $id)
{
    $refund = RefundController::findOrFail($id);
    $request->validate([
        'status' => 'required|in:approved,declined'
    ]);

    $refund->status = $request->status;
    $refund->save();

    return redirect()->back()->with('success', 'Status refund diperbarui.');
}

}
