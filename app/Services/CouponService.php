<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponService
{
    public function getAllCoupons()
    {
        return Coupon::orderBy('expiry_date', 'DESC')->paginate(12);
    }

    public function storeCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required',
            'value' => 'required',
            'cart_value' => 'required',
            'expiry_date' => 'required|date',
        ]);

        return Coupon::create([
            'code' => $request->code,
            'type' => $request->type,
            'value' => $this->sanitizeCurrency($request->value),
            'cart_value' => $this->sanitizeCurrency($request->cart_value),
            'expiry_date' => $request->expiry_date,
        ]);
    }

    public function getCouponById($id)
    {
        return Coupon::find($id);
    }

    public function updateCoupon(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'type' => 'required',
            'value' => 'required',
            'cart_value' => 'required',
            'expiry_date' => 'required|date',
        ]);

        $coupon = Coupon::find($request->id);
        if ($coupon) {
            $coupon->update([
                'code' => $request->code,
                'type' => $request->type,
                'value' => $this->sanitizeCurrency($request->value),
                'cart_value' => $this->sanitizeCurrency($request->cart_value),
                'expiry_date' => $request->expiry_date,
            ]);
        }

        return $coupon;
    }

    public function deleteCoupon($id)
    {
        $coupon = Coupon::find($id);
        if ($coupon) {
            $coupon->delete();
        }

        return $coupon;
    }

    private function sanitizeCurrency($value)
    {
        // Hapus titik dan karakter non-angka
        return floatval(str_replace('.', '', preg_replace('/[^\d.]/', '', $value)));
    }
}
