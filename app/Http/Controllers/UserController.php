<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use App\Services\UserService;
use App\Models\Address;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        return view("user.index");
    }

    public function orders()
    {
        $orders = $this->userService->getOrders();
        return view('user.orders.orders-home', compact('orders'));
    }

    public function order_details($order_id)
    {
        $orderData = $this->userService->getOrderDetails($order_id);
        if ($orderData) {
            return view('user.orders.orders-details', $orderData);
        }
        return redirect()->route('login');
    }

    public function order_cancel(Request $request)
    {
        $isCanceled = $this->userService->cancelOrder($request->order_id);
        if ($isCanceled) {
            return back()->with('status', "Pesanan telah berhasil dibatalkan!");
        }
        return back()->with('error', "Pembatalan pesanan gagal!");
    }

    /**
     * Submit refund request for an order item.
     */
    public function submitRefund(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'order_id' => 'required|exists:orders,id',
        ]);

        $orderItem = OrderItem::findOrFail($request->order_item_id);

        if ($orderItem->rstatus == 'pending' || $orderItem->rstatus == 'refunded' || $orderItem->rstatus == 'declined') {
            return back()->with('error', 'Produk ini sudah diajukan refund atau sudah diproses.');
        }

        $orderItem->rstatus = 'pending'; // hanya set ke pending
        $orderItem->save();

        return back()->with('success', 'Pengajuan refund berhasil dikirim, menunggu persetujuan admin.');
    }
    public function requestRefund(Request $request)
{
    $orderItem = OrderItem::find($request->order_item_id);
    if ($orderItem) {
        $orderItem->rstatus = 'pending'; // Hanya set ke pending!
        $orderItem->save();
        return back()->with('status', 'Pengajuan refund berhasil, menunggu persetujuan admin.');
    }
    return back()->with('status', 'Order item tidak ditemukan.');
}

    public function account()
    {
        $user = auth()->user();
        return view('user.account', compact('user'));
    }
    public function editAccount()
{
    $user = auth()->user();
    return view('user.account-edit', compact('user'));
}

public function updateAccount(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'mobile' => 'nullable|string|max:20',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->mobile = $request->mobile;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('user.account')->with('success', 'Data akun berhasil diperbarui.');
}
public function showAddress()
{
    $address = auth()->user()->address;
    return view('user.address', compact('address'));
}

public function editAddress()
{
    $address = auth()->user()->address;
    return view('user.address-edit', compact('address'));
}

public function updateAddress(Request $request)
{
    $request->validate([
        'name' => 'required',
        'phone' => 'required',
        'locality' => 'required',
        'address' => 'required',
        'city' => 'required',
        'state' => 'required',
        'country' => 'nullable',
        'landmark' => 'nullable',
        'zip' => 'nullable',
        'type' => 'nullable',
    ]);

    $user = auth()->user();

    $data = $request->only([
        'name', 'phone', 'locality', 'address', 'city', 'state', 'country',
        'landmark', 'zip', 'type'
    ]);
    $data['isdefault'] = 1;

    // Buat atau update alamat user
    $user->address()->updateOrCreate(['user_id' => $user->id], $data);

    return redirect()->route('address.view')->with('success', 'Alamat berhasil diperbarui.');
}
}
