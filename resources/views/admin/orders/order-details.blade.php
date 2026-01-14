@extends('layouts.admin')
@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Detail Pesanan</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.index') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">Pesanan</div>
                    </li>
                </ul>
            </div>

            <div class="wg-box">
                <div class="flex items-center justify-between gap10 flex-wrap">
                    <div class="wg-filter flex-grow">
                        <h5>Pesanan Detail</h5>
                    </div>
                    <a class="tf-button style-1 w208" href="{{ route('admin.orders') }}">Kembali</a>
                </div>
                <div class="table-responsive">
                    @if (Session::has('status'))
                        <p class="alert alert-success">{{ Session::get('status') }}</p>
                    @endif
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th class="text-center">Nama</th>
                            <th class="text-center">Telepon</th>
                            <th class="text-center">Kode Pos</th>
                            <th class="text-center">Tanggal Pesanan</th>
                            <th class="text-center">Tanggal Dikirim</th>
                            <th class="text-center">Tanggal Dibatalkan</th>
                            <th class="text-center">Tanggal Selesai</th>
                            <th class="text-center">Status Pesanan</th>
                        </tr>
                        <tr>
                            <td class="text-center">{{ $order->name }}</td>
                            <td class="text-center">{{ $order->phone }}</td>
                            <td class="text-center">{{ $order->zip }}</td>
                            <td class="text-center">
                                {{ $order->created_at->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }}
                            </td>
                            <td class="text-center">
                                @if ($order->status == 'delivered')
                                    {{ $order->delivered_date }}
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($order->status == 'canceled')
                                    {{ $order->canceled_date }}
                                @endif
                            </td>
                            <td class="text-center"> <!-- ✅ TAMBAHAN -->
                                @if ($order->status == 'completed')
                                    {{ $order->completed_date }}
                                @endif
                            </td>
                            <td class="text-center">
                                @if ($order->status == 'delivered')
                                    <span class="badge bg-success">Dikirim</span>
                                @elseif($order->status == 'canceled')
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @elseif($order->status == 'completed')
                                    <!-- ✅ TAMBAHAN -->
                                    <span class="badge bg-primary">Selesai</span>
                                @elseif($order->status == 'refunded')
                                    <!-- ✅ TAMBAHAN -->
                                    <span class="badge bg-danger">Dikembalikan</span>
                                @else
                                    <span class="badge bg-warning">Tertunda</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="wg-box mt-5">
                <div class="flex items-center justify-between gap10 flex-wrap">
                    <div class="wg-filter flex-grow">
                        <h5>Barang Dipesan</h5>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:250px;">Nama</th>
                                <th class="text-center" style="width:100px;">Harga</th>
                                <th class="text-center" style="width:100px;">Jumlah</th>
                                <th class="text-center" style="width:100px;">Kode Barang</th>
                                <th class="text-center" style="width:100px;">Kategori</th>
                                <th class="text-center" style="width:100px;">Brand</th>
                                <th class="text-center" style="width:100px;">Pilihan</th>
                                <th class="text-center" style="width:100px;">Status Pengembalian</th>
                                <th class="text-center" style="width:100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orderItems as $item)
                                <tr>
                                    <td class="pname text-center" style="vertical-align: middle;">
                                        <img src="{{ asset('uploads/products/thumbnails') }}/{{ $item->product->image }}"
                                            alt="{{ $item->product->name }}" class="product-thumb">
                                        <div class="name">
                                            <a href="{{ route('shop.product.details', ['product_slug' => $item->product->slug]) }}"
                                                target="_blank" class="body-title-2">{{ $item->product->name }}</a>
                                        </div>
                                    </td>
                                    <td class="text-center">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center">{{ $item->product->SKU }}</td>
                                    <td class="text-center">{{ $item->product->category->name }}</td>
                                    <td class="text-center">{{ $item->product->brand->name }}</td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        <ul
                                            style="list-style: none; padding: 0; margin: 0; text-align: left; display: inline-block;">
                                            @php
                                                $opts = json_decode($item->options, true);
                                            @endphp
                                            @if (is_array($opts))
                                                @foreach ($opts as $key => $value)
                                                    <li>{{ ucfirst($key) }}: {{ $value }}</li>
                                                @endforeach
                                            @endif
                                            @if ($item->size)
                                                <li>Ukuran: {{ $item->size }}</li>
                                            @endif
                                            @if ($item->color)
                                                <li>Warna: {{ $item->color }}</li>
                                            @endif
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->rstatus == 'pending')
                                            <span class="badge bg-warning">Tertunda</span>
                                        @elseif ($item->rstatus == 'refunded')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif ($item->rstatus == 'declined')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($item->rstatus == 'pending')
                                            <form action="{{ route('admin.order.refund.approve') }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                                                <button type="submit" class="btn btn-success btn-sm">Ya</button>
                                            </form>
                                            <form action="{{ route('admin.order.refund.decline') }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                                                <button type="submit" class="btn btn-danger btn-sm">Tidak</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="divider"></div>
                <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                    {{ $orderItems->links('pagination::bootstrap-5') }}
                </div>
            </div>

            <div class="wg-box mt-5">
                <h5>Alamat Pengiriman</h5>
                <table class="table table-striped table-bordered table-transaction">
                    <tbody>
                        <tr>
                            <th>Nama</th>
                            <th>Nomor HP</th>
                            <th>Alamat</th>
                            <th>Kelurahan/Desa</th>
                            <th>Kecamatan</th>
                            <th>Kabupaten</th>
                            <th>Provinsi</th>
                            <th>Kode Pos</th>
                            <th>Patokan</th>
                        </tr>
                        <tr>
                            <td>{{ $order->name }}</td>
                            <td>{{ $order->phone }}</td>
                            <td>{{ $order->address }}</td>
                            <td>{{ $order->locality }}</td>
                            <td>{{ $order->city }}</td>
                            <td>{{ $order->country }}</td>
                            <td>{{ $order->state }}</td>
                            <td>{{ $order->zip }}</td>
                            <td>{{ $order->landmark }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="wg-box mt-5">
                    <h5>Transaksi</h5>
                    <table class="table table-striped table-bordered table-transaction">
                        <tbody>
                            <tr>
                                <th>Subtotal</th>
                                <th>Pajak</th>
                                <th>Discount</th>
                                <th>Total</th>
                                <th>Metode Pembayaran</th>
                                <th>Status</th>
                            </tr>
                            <tr>
                                <td>{{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                <td>{{ number_format($order->tax, 0, ',', '.') }}</td>
                                <td>{{ number_format($order->discount, 0, ',', '.') }}</td>
                                <td>{{ number_format($order->total, 0, ',', '.') }}</td>
                                <td>{{ $transaction->mode }}</td>
                                <td>
                                    @if ($transaction->status == 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($transaction->status == 'declinded')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @elseif($transaction->status == 'refunded')
                                        <span class="badge bg-secondary">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-warning">Tertunda</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="wg-box mt-5">
                    <h5>Update Status Pesanan</h5>
                    <form action="{{ route('admin.order.status.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="order_id" value="{{ $order->id }}" />
                        <div class="row">
                            <div class="col-md-3">
                                <div class="select">
                                    <select id="order_status" name="order_status">
                                        <option value="ordered" {{ $order->status == 'ordered' ? 'selected' : '' }}>
                                            Tertunda
                                        </option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                            Dikirim
                                        </option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                        <option value="canceled" {{ $order->status == 'canceled' ? 'selected' : '' }}>
                                            Dibatalkan</option>
                                        <option value="refunded" {{ $order->status == 'refunded' ? 'selected' : '' }}>
                                            Dikembalikan</option>
                                    </select>
                                    <div class="form-group mt-2" id="alasan_box" style="display:none;">
                                        <label>Alasan Pembatalan</label>
                                        <input type="text" name="alasan" class="form-control"
                                            placeholder="Masukkan alasan pembatalan">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary tf-button w208">Update Status</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    @endsection

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const statusSelect = document.getElementById('order_status');
                const alasanBox = document.getElementById('alasan_box');
                if (statusSelect && alasanBox) {
                    function toggleAlasan() {
                        if (statusSelect.value === 'canceled') {
                            alasanBox.style.display = 'block';
                        } else {
                            alasanBox.style.display = 'none';
                        }
                    }
                    statusSelect.addEventListener('change', toggleAlasan);
                    toggleAlasan();
                }
            });
        </script>
    @endpush
