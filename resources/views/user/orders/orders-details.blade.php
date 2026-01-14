@extends('layouts.app')
@section('content')
    <style>
        .pt-90 {
            padding-top: 90px !important;
        }

        .pr-6px {
            padding-right: 6px;
            text-transform: uppercase;
        }

        .my-account .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 40px;
            border-bottom: 1px solid;
            padding-bottom: 13px;
        }

        .my-account .wg-box {
            display: flex;
            flex-direction: column;
            gap: 24px;
            padding: 24px;
            border-radius: 12px;
            background: var(--White);
            box-shadow: 0px 4px 24px 2px rgba(20, 25, 38, 0.05);
        }

        .bg-success {
            background-color: #40c710 !important;
        }

        .bg-danger {
            background-color: #f44032 !important;
        }

        .bg-warning {
            background-color: #f5d700 !important;
            color: #000;
        }

        .table-transaction>tbody>tr:nth-of-type(odd) {
            --bs-table-accent-bg: #fff !important;
        }

        .table-transaction th,
        .table-transaction td {
            padding: 0.625rem 1.5rem 0.25rem !important;
            color: #000 !important;
            white-space: nowrap;
        }

        .table> :not(caption)>tr>th {
            padding: 0.625rem 1.5rem 0.25rem !important;
            background-color: #6a6e51 !important;
        }

        .table-bordered> :not(caption)>*>* {
            border-width: inherit;
            border: 1px solid #e1e1e1;
            font-size: 14px;
            line-height: 32px;
            vertical-align: middle;
        }

        .table-striped .image {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 10px;
            overflow: hidden;
        }

        .table-striped td:nth-child(1) {
            min-width: 120px;
        }

        .table-striped td:nth-child(2),
        .table-striped td:nth-child(3),
        .table-striped td:nth-child(4),
        .table-striped td:nth-child(5),
        .table-striped td:nth-child(6) {
            min-width: 100px;
        }

        .table-striped td:nth-child(7) {
            min-width: 120px;
        }

        .pname {
            display: flex;
            gap: 13px;
        }

        .table-bordered> :not(caption)>tr>th,
        .table-bordered> :not(caption)>tr>td {
            border-width: 1px 1px;
            border-color: #6a6e51;
        }
    </style>

    <main class="pt-90" style="padding-top: 0px;">
        <div class="mb-4 pb-4"></div>
        <section class="my-account container">
            <h2 class="page-title">Detail Pesanan</h2>
            <div class="row">
                <div class="col-lg-2">
                    @include('user.account-nav')
                </div>
                <div class="col-lg-10">
                    <div class="wg-box">
                        <div class="flex items-center justify-between gap10 flex-wrap">
                            <div class="row">
                                <div class="col-6">
                                    <h5>Pesanan Detail</h5>
                                </div>
                                <div class="col-6 text-right">
                                    <a class="btn btn-sm btn-danger" href="{{ route('user.orders') }}">Kembali</a>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            @if (Session::has('status'))
                                <p class="alert alert-success">{{ Session::get('status') }}</p>
                            @endif
                            <table class="table table-bordered table-striped table-transaction">
                                <tr>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Nomer Telepon</th>
                                    <th class="text-center">Kode Pos</th>
                                    <th class="text-center">Tanggal Pesanan</th>
                                    <th class="text-center">Tanggal Dikirim</th>
                                    <th class="text-center">Tanggal Dibatalkan</th>
                                    <th class="text-center">Tanggal Selesai</th>
                                    <th class="text-center">Status Pesanan</th>
                                    <th class="text-center">Keterangan Pembatalan</th>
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
                                    <td class="text-center">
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
                                            <span class="badge bg-primary">Selesai</span>
                                        @elseif($order->status == 'refunded')                                        
                                            <span class="badge bg-danger">dikembalikan</span>
                                        @else
                                            <span class="badge bg-warning">Tertunda</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $order->keterangan }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="wg-box mt-5">
                        <div class="flex items-center justify-between gap10 flex-wrap">
                            <div class="wg-filter flex-grow">
                                <h5>Barang yang Dipesan</h5>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Kategori</th>
                                        <th class="text-center">Brand</th>
                                        <th class="text-center">Status Pengembalian</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->orderItems as $item) 
                                        <tr>
                                            <td class="pname">
                                                <div class="image">
                                                    <img src="{{ asset('uploads/products/thumbnails') }}/{{ $item->product->image }}"
                                                        alt="{{ $item->product->name }}" class="image">
                                                </div>
                                                <div class="name">
                                                    <a href="{{ route('shop.product.details', ['product_slug' => $item->product->slug]) }}"
                                                        target="_blank" class="body-title-2">{{ $item->product->name }}
                                                </div>
                                            </td>
                                            <td class="text-center">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                            <td class="text-center">{{ $item->quantity }}</td>
                                            <td class="text-center">{{ $item->product->category->name }}</td>
                                            <td class="text-center">{{ $item->product->brand->name }}</td>
                                            <td class="text-center">
                                                @if ($item->rstatus == 'no')
                                                    <span class="badge bg-secondary">-</span>
                                                @elseif ($item->rstatus == 'pending')
                                                    Tertunda
                                                @elseif ($item->rstatus == 'refunded')
                                                    Disetujui
                                                @elseif ($item->rstatus == 'declined')
                                                    Ditolak
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="list-icon-function view-icon mb-2">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                </div>
                                                @if ($order->status == 'completed' && $item->rstatus == 'no')
                                                    <form action="{{ route('user.order.refund') }}" method="POST"
                                                        onsubmit="return confirm('Ajukan refund untuk produk ini?');">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                                                        <input type="hidden" name="rstatus" value="pending">
                                                        <button type="submit" class="btn btn-sm btn-warning">Ajukan
                                                            Pengembalian</button>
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
                        <div class="table-responsive">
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
                        </div>
                    </div>

                    <div class="wg-box mt-5">
                        <h5>Transaksi</h5>
                        <table class="table table-striped table-bordered table-transaction">
                            <tbody>
                                <tr>
                                    <th>Subtotal</th>
                                    <th>Pajak</th>
                                    <th>Diskon</th>
                                    <th>Total</th>
                                    <th>Metode Pembayaran</th>
                                    <th>Status</th>
                                </tr>
                                <tr>
                                    <td>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($order->tax, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($order->discount, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>{{ $transaction->mode }}</td>
                                    <td class="text-center">{{ $item->rstatus == 0 ? 'No' : 'Yes' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @if ($order->status == 'ordered')
                        <div class="wg-box mt-5 text-right">
                            <form action="{{ route('user.order.cancel') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="order_id" value="{{ $order->id }}" />
                                <button type="buttun" class="btn btn-danger cancel-order">Batalkan Pesanan</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('.cancel-order').on('click', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                swal({
                    title: "Are You Sure?",
                    text: "You want to cancel this Order?",
                    type: "warning",
                    buttons: ["No", "Yes"],
                    confirmButtonColor: '#dc3545'
                }).then(function(result) {
                    if (result) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
