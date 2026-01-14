<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Surfsidemedia\Shoppingcart\Facades\Cart as CartFacade;

class CartController extends Controller
{
    public function index()
    {
        $items = CartFacade::instance('cart')->content();
        return view('cart.cart-home', compact('items'));
    }

    public function add_to_cart(Request $request)
    {
        CartFacade::instance('cart')->add(
            $request->id,
            $request->name,
            $request->quantity,
            $request->price,
            [
                'size' => $request->size,
                'color' => $request->color,
            ]
        )->associate('App\Models\Product');
        return redirect()->back();
    }
    public function increase_cart_quantity($rowId)
    {
        $product = CartFacade::instance('cart')->get($rowId);
        $qty = $product->qty + 1;
        CartFacade::instance('cart')->update($rowId, $qty);
        return redirect()->back();
    }

    public function decrease_cart_quantity($rowId)
    {
        $product = CartFacade::instance('cart')->get($rowId);
        $qty = $product->qty - 1;
        CartFacade::instance('cart')->update($rowId, $qty);
        return redirect()->back();
    }

    public function remove_item($rowId)
    {
        CartFacade::instance('cart')->remove($rowId);
        return redirect()->back();
    }

    public function empty_cart()
    {
        CartFacade::instance('cart')->destroy();
        return redirect()->back();
    }

    public function apply_coupon_code(Request $request)
    {
        $coupon_code = $request->coupon_code;
        if (isset($coupon_code)) {
            $coupon = Coupon::where('code', $coupon_code)
                ->where('expiry_date', '>=', Carbon::today())
                ->where('cart_value', '<=', (float) str_replace(',', '', CartFacade::instance('cart')->subtotal()))
                ->first();

            if (!$coupon) {
                return redirect()->back()->with('error', 'Kode kupon tidak valid');
            } else {
                Session::put('coupon', [
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                    'cart_value' => $coupon->cart_value,
                ]);
                $this->calculate_discount();
                return redirect()->back()->with('success', 'Kupon telah digunakan!');
            }
        } else {
            return redirect()->back()->with('error', 'kupon tidak valid');
        }
    }

    public function calculate_discount()
    {
        $discount = 0;
        $subtotal = (float) str_replace(',', '', CartFacade::instance('cart')->subtotal());
        if (Session::has('coupon')) {
            if (Session::get('coupon')['type'] == 'fixed') {
                $discount = Session::get('coupon')['value'];
            } else {
                $discount = ($subtotal * Session::get('coupon')['value']) / 100;
            }
            $subtotalAfterDiscount = $subtotal - $discount;
            $taxAfterDiscount = ($subtotalAfterDiscount * config('cart.tax')) / 100;
            $totalAfterDiscount = $subtotalAfterDiscount + $taxAfterDiscount;

            Session::put('discounts', [
                'discount' => number_format(floatval($discount), 2, '.', ''),
                'subtotal' => number_format(floatval($subtotalAfterDiscount), 2, '.', ''),
                'tax' => number_format(floatval($taxAfterDiscount), 2, '.', ''),
                'total' => number_format(floatval($totalAfterDiscount), 2, '.', ''),
            ]);
        }
    }

    public function remove_coupon_code()
    {
        Session::forget('coupon');
        Session::forget('discounts');
        return back()->with('success', 'Kupon telah dihapus!');
    }

    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $address = Address::where('user_id', Auth::user()->id)->where('isdefault', 1)->first();
        return view('checkout.checkout-home', compact('address'));
    }

    public function place_an_order(Request $request)
    {
        $user_id = Auth::user()->id;
        $address = Address::where('user_id', $user_id)->where('isdefault', true)->first();
        if (!$address) {
            $request->validate([
                'name' => 'required|max:100',
                'phone' => 'required|numeric|digits:10',
                'zip' => 'required| numeric|digits:6',
                'state' => 'required',
                'city' => 'required',
                'address' => 'required',
                'locality' => 'required',
                'landmark' => 'required',
            ]);

            $address = new Address();
            $address->name = $request->name;
            $address->phone = $request->phone;
            $address->zip = $request->zip;
            $address->state = $request->state;
            $address->city = $request->city;
            $address->address = $request->address;
            $address->locality = $request->locality;
            $address->landmark = $request->landmark;
            $address->country = $request->country;
            $address->user_id = $user_id;
            $address->isdefault = true;
            $address->save();
        }

        $this->setAmountforCheckout();
        $order = new Order();
        $order->user_id = $user_id;
        $order->subtotal = str_replace(',', '', Session::get('checkout')['subtotal']);
        $order->discount = str_replace(',', '', Session::get('checkout')['discount']);
        $order->tax = str_replace(',', '', Session::get('checkout')['tax']);
        $order->total = str_replace(',', '', Session::get('checkout')['total']);
        $order->name = $address->name;
        $order->phone = $address->phone;
        $order->locality = $address->locality;
        $order->address = $address->address;
        $order->city = $address->city;
        $order->state = $address->state;
        $order->country = $address->country;
        $order->landmark = $address->landmark;
        $order->zip = $address->zip;

        $order->save();

        foreach (CartFacade::instance('cart')->content() as $item) {
            $orderItem = new OrderItem();
            $orderItem->product_id = $item->id;
            $orderItem->order_id = $order->id;
            $orderItem->price = $item->price;
            $orderItem->quantity = $item->qty;
            $orderItem->size = $item->options['size'] ?? null;
            $orderItem->color = $item->options['color'] ?? null;
            $orderItem->save();
        }

        $transaction = new Transaction();
        $transaction->user_id = $user_id;
        $transaction->order_id = $order->id;
        $transaction->mode = $request->mode;
        $transaction->status = 'pending';
        $transaction->save();

        $wa_number = '6287766587729';

        date_default_timezone_set('Asia/Jakarta');

        // Format pesan WA cantik
        $message = "🛒 *Pesanan Baru dari Website:*\n\n";
        $message .= "====================\n";
        $message .= "📦 *Daftar Produk:*\n";

        foreach (CartFacade::instance('cart')->content() as $item) {
            $message .= "- {$item->name} x {$item->qty} = Rp " . number_format($item->price * $item->qty, 0, ',', '.') . "\n";
            $message .= "- Ukuran: " . $item->options['size'] . "\n";
            $message .= "- Warna: " . $item->options['color'] . "\n";
        }

        $message .= "====================\n";
        $message .= "🧾 *Metode Pembayaran:* " . "{$request->mode}" . "\n";

        // Tambahkan info diskon jika ada
        if (Session::has('discounts') && Session::get('discounts')['discount'] > 0) {
            $message .= "💸 *Diskon:* Rp " . number_format(Session::get('discounts')['discount'], 0, ',', '.') . "\n";
        }

        $message .= "🧾 *Total Pembayaran:* Rp " . number_format($order->total, 0, ',', '.') . "\n\n";

        $message .= "====================\n";
        $message .= "👤 *Data Pemesan:*\n";
        $message .= "• Nama     : {$order->name}\n";
        $message .= "• Telepon  : {$order->phone}\n\n";

        $message .= "📍 *Alamat Pengiriman:*\n";
        $message .= "{$order->address}\n";
        if ($order->locality) {
            $message .= "Kel. {$order->locality}\n";
        }
        $message .= "Kec. {$order->city}, {$order->country}, {$order->state} - {$order->zip}\n";
        if ($order->landmark) {
            $message .= "Patokan: {$order->landmark}\n";
        }

        $message .= "\n🕒*Waktu Pesan:* " . date('d F Y - H:i') . " WIB\n";
        $message .= "\nMohon segera konfirmasi ya kak 🙏";

        // Bersihkan keranjang dan session
        CartFacade::instance('cart')->destroy();
        if (Session::has('coupon')) {
            $couponCode = Session::get('coupon')['code'];
            \App\Models\Coupon::where('code', $couponCode)->delete();
        }
        Session::forget('coupon');
        Session::forget('discounts');
        Session::forget('checkout');
        Session::put('order_id', $order->id);

        // Redirect ke WhatsApp
        $wa_url = 'https://wa.me/' . $wa_number . '?text=' . urlencode($message);
        return view('checkout.redirect-to-wa', [
            'wa_url' => $wa_url
        ]);
    }

    public function setAmountforCheckout()
    {
        if (!CartFacade::instance('cart')->content()->count() > 0) {
            Session::forget('checkout');
            return;
        }

        if (Session::has('coupon')) {
            Session::put('checkout', [
                'discount' => Session::get('discounts')['discount'],
                'subtotal' => Session::get('discounts')['subtotal'],
                'tax' => Session::get('discounts')['tax'],
                'total' => Session::get('discounts')['total'],
            ]);
        } else {
            Session::put('checkout', [
                'discount' => 0,
                'subtotal' => (float) str_replace(',', '', CartFacade::instance('cart')->subtotal()),
                'tax' => CartFacade::instance('cart')->tax(),
                'total' => (float) str_replace(',', '', CartFacade::instance('cart')->total()),
            ]);
        }
    }

    public function order_confirmation()
    {
        if (Session::has('order_id')) {
            $order = Order::find(Session::get('order_id'));
            return view('checkout.order-confirmation', compact('order'));
        }
        return redirect()->route('cart.index');
    }
}
