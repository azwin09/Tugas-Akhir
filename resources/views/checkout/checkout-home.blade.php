@extends('layouts.app')
@section('content')
    <style>
        .form-control[readonly] {
            background-color: #fff !important;
            opacity: 1;
        }
    </style>
    <main class="pt-90">
        <div class="mb-4 pb-4"></div>
        <section class="shop-checkout container">
            <h2 class="page-title">Pengiriman dan Pembayaran</h2>
            <div class="checkout-steps">
                <a href="{{ route('cart.index') }}" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">01</span>
                    <span class="checkout-steps__item-title">
                        <span>Keranjang Belanja</span>
                        <em>Kelola Daftar Barang Anda</em>
                    </span>
                </a>
                <a href="javascript::void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">02</span>
                    <span class="checkout-steps__item-title">
                        <span>Pengiriman Dan Pembayaran</span>
                        <em>Periksa Daftar Barang Anda</em>
                    </span>
                </a>
                <a href="javascript::void(0)" class="checkout-steps__item">
                    <span class="checkout-steps__item-number">03</span>
                    <span class="checkout-steps__item-title">
                        <span>Konfirmasi</span>
                        <em>Tinjau Dan Kirim Pesanan Anda</em>
                    </span>
                </a>
            </div>
            <form name="checkout-form" action="{{ route('cart.place.an.order') }}" method="POST">
                @csrf
                <div class="checkout-form">
                    <div class="billing-info__wrapper">
                        <div class="row">
                            <div class="col-6">
                                <h4>Detail Pengiriman</h4>
                            </div>
                            <div class="col-6">
                            </div>
                        </div>
                        @if ($address)
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->name }}" readonly>
                                        <label>Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->phone }}" readonly>
                                        <label>Nomor Telepon</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->address }}" readonly>
                                        <label>Alamat</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->locality }}"
                                            readonly>
                                        <label>Kelurahan/Desa</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->city }}" readonly>
                                        <label>Kecamatan</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->country }}" readonly>
                                        <label>Kabupaten</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->state }}" readonly>
                                        <label>Provinsi</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->zip }}" readonly>
                                        <label>Kode Pos</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" value="{{ $address->landmark }}"
                                            readonly>
                                        <label>Patokan</label>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="name" required=""
                                            value="{{ old('name') }}">
                                        <label for="name">Nama Lengkap*</label>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="phone" required=""
                                            value="{{ old('phone') }}">
                                        <label for="phone">Nomer Telepon*</label>
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="address" required=""
                                            value="{{ old('address') }}">
                                        <label for="address">Alamat*</label>
                                        @error('address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="locality" required=""
                                            value="{{ old('locality') }}">
                                        <label for="locality">Kelurahan/Desa*</label>
                                        @error('locality')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="city" required=""
                                            value="{{ old('city') }}">
                                        <label for="city">Kecamatan*</label>
                                        @error('city')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="country" required
                                            value="{{ old('country') }}">
                                        <label for="country">Kabupaten*</label>
                                        @error('country')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="state"
                                            required=""value="{{ old('state') }}">
                                        <label for="state">Provinsi*</label>
                                        @error('state')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div> 
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="zip" required=""
                                            value="{{ old('zip') }}">
                                        <label for="zip">Kode Pos*</label>
                                        @error('zip')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating my-3">
                                        <input type="text" class="form-control" name="landmark" required=""
                                            value="{{ old('landmark') }}">
                                        <label for="landmark">Patokan*</label>
                                        @error('landmark')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="checkout__totals-wrapper">
                        <div class="sticky-content">
                            <div class="checkout__totals">
                                <h3>Pesanan Anda</h3>
                                <table class="checkout-cart-items" style="width:100%;">
                                    <tbody>
                                        @foreach (Cart::instance('cart')->content() as $item)
                                            <tr>
                                                <th style="width:40%;">Produk</th>
                                                <th class="text-right">{{ $item->name }} x {{ $item->qty }}</th>
                                            </tr>
                                            <tr>
                                                <th>Ukuran</th>
                                                <th class="text-right">{{ $item->options['size'] ?? '-' }}</th>
                                            </tr>
                                            <tr>
                                                <th>Warna</th>
                                                <th class="text-right">{{ $item->options['color'] ?? '-' }}</th>
                                            </tr>
                                            <tr>
                                                <th>Subtotal</th>
                                                <th class="text-right">Rp
                                                    {{ number_format($item->price * $item->qty, 0, ',', '.') }}</th>
                                            </tr>
                                            <tr>
                                                <th colspan="2" style="border-bottom:1px solid #ccc; height:10px;">
                                                </th>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                @php
                                    function cleanMoney($value)
                                    {
                                        return floatval(preg_replace('/[^\d.]/', '', $value));
                                    }
                                    $subtotal = cleanMoney(Cart::instance('cart')->subtotal());
                                    $tax = cleanMoney(Cart::instance('cart')->tax());
                                    $total = cleanMoney(Cart::instance('cart')->total());
                                @endphp

                                @if (Session::has('discounts'))
                                    <table class="checkout-totals" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <th>Discount ({{ Session::get('coupon')['code'] }})</th>
                                                <td class="text-right">- Rp
                                                    {{ number_format(Session::get('discounts')['discount'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Subtotal Sesudah Discount</th>
                                                <td class="text-right">Rp
                                                    {{ number_format(Session::get('discounts')['subtotal'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Pajak</th>
                                                <td class="text-right">Rp
                                                    {{ number_format(Session::get('discounts')['tax'], 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td class="text-right">Rp
                                                    {{ number_format(Session::get('discounts')['total'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @else
                                    <table class="checkout-totals" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <th>Pajak</th>
                                                <td class="text-right">Rp {{ number_format($tax, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                @endif
                            </div>

                            <div class="checkout__payment-methods">
                                <select class="form-control" name="mode" id="">
                                    <option value="" selected hidden>-- Pilih Pembayaran --</option>
                                    <option value="qris">Qris</option>
                                    <option value="transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <button class="btn btn-primary btn-checkout">BAYAR</button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </main>
@endsection
