@extends('layouts.admin')
@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="tf-section-2 mb-30">
                <div class="flex gap20 flex-wrap-mobile">
                    <div class="w-half">
                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="icon-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Jumlah Pesanan (pcs)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->Total, 0, ',', '.') }} </h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="icon-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Jumlah Pesanan Dikirim (pcs)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalDelivered, 0, ',', '.')  }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="icon-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Jumlah Pesanan Tertunda (pcs)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalOrdered, 0, ',', '.')  }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="icon-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Jumlah Pesanan Dibatalkan (pcs)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalCanceled,0, ',', '.')  }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="icon-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Jumlah Pesanan Selesai (pcs)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalCompleted, 0, ',', '.')  }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-half">
                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Total Pesanan (Rp)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalAmount, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Total Pesanan Dikirim (Rp)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalDeliveredAmount, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Total Pesanan Tertunda (Rp)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalOrderedAmount, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Total Pesanan Dibatalkan (Rp)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalCanceledAmount, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="wg-chart-default mb-20">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap14">
                                    <div class="image ic-bg">
                                        <i class="fa-solid fa-rupiah-sign"></i>
                                    </div>
                                    <div>
                                        <div class="body-text mb-2">Total Pesanan Selesai (Rp)</div>
                                        <h4>{{ number_format($dashboardDatas[0]->TotalCompletedAmount, 0, ',', '.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="wg-box">
                    <div class="flex items-center justify-between">
                        <h5>Pendapatan Bulanan</h5>
                    </div>
                    <div class="flex flex-wrap gap40">
                        <div>
                            <div class="mb-2">
                                <div class="block-legend">
                                    <div class="dot t1"></div>
                                    <div class="text-tiny">Total</div>
                                </div>
                            </div>
                            <div class="flex items-center gap10">
                                <h4>Rp {{ number_format($dashboardDatas[0]->TotalAmount, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2">
                                <div class="block-legend">
                                    <div class="dot t2"></div>
                                    <div class="text-tiny">Tertunda</div>
                                </div>
                            </div>
                            <div class="flex items-center gap10">
                                <h4>{{ number_format($dashboardDatas[0]->TotalOrderedAmount, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                        <div>
                            <div class="mb-2">
                                <div class="block-legend">
                                    <div class="dot t2"></div>
                                    <div class="text-tiny">Dikirim</div>
                                </div>
                            </div>
                            <div class="flex items-center gap10">
                                <h4>Rp{{ number_format($dashboardDatas[0]->TotalDeliveredAmount, 0, ',', '.') }}</h4>
                            </div>
                            <div class="mb-2">
                                <div class="block-legend">
                                    <div class="dot t2"></div>
                                    <div class="text-tiny">Dibatalkan</div>
                                </div>
                            </div>
                            <div class="flex items-center gap10">
                                <h4>Rp{{ number_format($dashboardDatas[0]->TotalCanceledAmount, 0, ',', '.') }}</h4>
                            </div>
                            <div class="mb-2">
                                <div class="block-legend">
                                    <div class="dot t2"></div>
                                    <div class="text-tiny">Selesai</div>
                                </div>
                            </div>
                            <div class="flex items-center gap10">
                                <h4>Rp{{ number_format($dashboardDatas[0]->TotalCompletedAmount, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                    <form method="get" action="{{ route('admin.index') }}" class="mb-3 d-flex gap-2">
                        <select name="tahun" onchange="this.form.submit()">
                            @for ($y = date('Y'); $y >= 2025; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                        <select name="bulan" onchange="this.form.submit()">
                            <option value="">Semua Bulan</option>
                            @foreach ([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ] as $num => $nama)
                                <option value="{{ $num }}" {{ (request('bulan') == $num) ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div id="line-chart-8"></div>
                </div>

            </div>
            <div class="tf-section mb-30">

                <div class="wg-box">
                    <div class="flex items-center justify-between">
                        <h5>Pesanan Terbaru</h5>
                        <div class="dropdown default">
                            <a class="btn btn-secondary dropdown-toggle" href="{{ route('admin.orders') }}">
                                <span class="view-all">Lihat Semua</span>
                            </a>
                        </div>
                    </div>
                    <div class="wg-table table-all-user">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width:70px;padding-left: 25px;">No</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">Telepon</th>
                                        <th class="text-center">Subtotal</th>
                                        <th class="text-center">Pajak</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Waktu Pesanan</th>
                                        <th class="text-center">Total Barang</th>
                                        <th class="text-center">Dikirim</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $index => $order)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td class="text-center">{{ $order->name }}</td>
                                            <td class="text-center">{{ $order->phone }}</td>
                                            <td class="text-center">Rp{{ number_format($order->subtotal, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">Rp{{ number_format($order->tax, 0, ',', '.') }}</td>
                                            <td class="text-center">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                @if ($order->status == 'delivered')
                                                    <span class="badge bg-success">Dikirim</span>
                                                @elseif ($order->status == 'completed')
                                                    <span class="badge bg-primary">Selesai</span>
                                                @elseif($order->status == 'canceled')
                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                @elseif($order->status == 'refunded')
                                                    <span class="badge bg-danger">Dikembalikan</span>
                                                @else
                                                    <span class="badge bg-warning">Tertunda</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }}</td>
                                            <td class="text-center">{{ $order->orderItems->count() }}</td>
                                            <td class="text-center">{{ $order->delivered_date }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.order.details', ['order_id' => $order->id]) }}">
                                                    <div class="list-icon-function view-icon">
                                                        <div class="item eye">
                                                            <i class="icon-eye"></i>
                                                        </div>
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('scripts')
    <script>
        (function($) {

            var tfLineChart = (function() {

                var chartBar = function() {

                    var chartCategories = @json($categories);
                    var chartTotal = @json($AmountM);
                    var chartPending = @json($OrderedAmountM);
                    var chartDelivered = @json($DeliveredAmountM);
                    var chartCanceled = @json($CanceledAmountM);
                    var chartCompleted = @json($CompletedAmountM);

                    var options = {
                        series: [
                            { name: 'Total', data: chartTotal },
                            { name: 'Tertunda', data: chartPending },
                            { name: 'Dikirim', data: chartDelivered },
                            { name: 'Dibatalkan', data: chartCanceled },
                            { name: 'Selesai', data: chartCompleted }
                        ],
                        chart: { type: 'bar', height: 325, toolbar: { show: false } }, // Ubah 'line' menjadi 'bar'
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '40%',
                                endingShape: 'rounded'
                            }
                        },
                        dataLabels: { enabled: false },
                        legend: { show: false },
                        colors: ['#2377FC', '#FFA500', '#078407', '#FF0000', '#008CBA'],
                        stroke: { show: false },
                        xaxis: {
                            labels: { style: { colors: '#212529' } },
                            categories: chartCategories,
                        },
                        yaxis: { show: false },
                        fill: { opacity: 1 },
                        tooltip: {
                            y: { formatter: function(val) { return "Rp " + val + "" } }
                        }
                    };

                    chart = new ApexCharts(
                        document.querySelector("#line-chart-8"),
                        options
                    );
                    if ($("#line-chart-8").length > 0) {
                        chart.render();
                    }
                };

                /* Function ============ */
                return {
                    init: function() {},

                    load: function() {
                        chartBar();
                    },
                    resize: function() {},
                };
            })();

            jQuery(document).ready(function() {});

            jQuery(window).on("load", function() {
                tfLineChart.load();
            });

            jQuery(window).on("resize", function() {});
        })(jQuery);
    </script>
@endpush

