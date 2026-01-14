@extends('layouts.app')
@section('content')
    <main class="pt-90">
        <div class="mb-4 pb-4"></div>
        <section class="shop-checkout container">
            <h2 class="page-title">Pesanan Diterima</h2>
            <div class="checkout-steps">
                <a href="javascript:void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">01</span>
                    <span class="checkout-steps__item-title">
                        <span>Keranjang Belanja</span>
                        <em>Kelola Daftar Barang Anda</em>
                    </span>
                </a>
                <a href="javascript:void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">02</span>
                    <span class="checkout-steps__item-title">
                        <span>Pengiriman Dan Pembayaran</span>
                        <em>Periksa Daftar Barang Anda</em>
                    </span>
                </a>
                <a href="javascript:void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">03</span>
                    <span class="checkout-steps__item-title">
                        <span>Konfirmasi</span>
                        <em>Tinjau Dan Kirim Pesanan Anda</em>
                    </span>
                </a>
            </div>
            <div class="order-complete">
                <div class="order-complete__message">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="40" fill="#B9A16B" />
                        <circle cx="40" cy="40" r="28" fill="white" />
                        <path d="M40 24V40L52 46" stroke="#B9A16B" stroke-width="4" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <h3>Menunggu Admin Mengupdate Pesanan!</h3>
                    <p>Terima kasih. Pesanan Anda telah diterima.</p>
                </div>
                <div class="order-info">
                    <div class="order-info__item">
                        <label>Nomor Pesanan</label>
                        <span>{{ $order->id }}</span>
                    </div>
                    <div class="order-info__item">
                        <label>Tanggal</label>
                        <span>
                            {{ \Carbon\Carbon::parse($order->created_at)->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }}
                        </span>
                    </div>
                    <div class="order-info__item">
                        <label>Total</label>
                        <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="order-info__item">
                        <label>Paymetn Method</label>
                        <span>{{ optional($order->transaction)->mode ?? '-' }}</span>

                    </div>
                </div>
                <div class="checkout__totals-wrapper">
                    <div class="checkout__totals">
                        <h3>Detail Pesanan</h3>
                        <table class="checkout-totals">
                            <tbody>
                                @foreach ($order->orderItems as $item)
                                    <tr>
                                        <th>PRODUCT</th>
                                        <td class="text-right">
                                            {{ $item->product->name }} x {{ $item->quantity }}
                                        </td>

                                    </tr>
                                    <tr>
                                        <th>
                                            UKURAN
                                        </th>
                                        <td class="text-right">
                                            {{ $item->size ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            WARNA
                                        </th>
                                        <td class="text-right">
                                            {{ $item->color ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th>SUBTOTAL</th>
                                    <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>DISCOUNT</th>
                                    <td class="text-right">Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>PAJAK</th>
                                    <td class="text-right">Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th>TOTAL</th>
                                    <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
