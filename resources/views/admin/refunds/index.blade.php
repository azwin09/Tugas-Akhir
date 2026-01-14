@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Pengembalian Dana</h3>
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
                    <div class="text-tiny">Refund</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="wg-table table-all-user">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Nama User</th>
                                <th>Alasan Refund</th>
                                <th>Status</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($refunds as $refund)
                                <tr>
                                    <td>{{ $refund->order_id }}</td>
                                    <td>{{ $refund->order->user->name ?? '-' }}</td>
                                    <td>{{ $refund->reason }}</td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'pending' => 'badge bg-warning text-dark',
                                                'approved' => 'badge bg-success',
                                                'rejected' => 'badge bg-danger',
                                            ][$refund->status];
                                        @endphp
                                        <span class="{{ $badgeClass }}">{{ ucfirst($refund->status) }}</span>
                                    </td>
                                    <td>{{ $refund->created_at->format('d M Y') }}</td>
                                    <td>
                                        <form action="{{ route('admin.refund.update', $refund->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-select form-select-sm" onchange="if(confirm('Yakin ubah status refund?')) this.form.submit()">
                                                <option value="pending" {{ $refund->status == 'pending' ? 'selected' : '' }}>Tertunda</option>
                                                <option value="approved" {{ $refund->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                                <option value="rejected" {{ $refund->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada permintaan refund.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($refunds instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="divider"></div>
                <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                    {{ $refunds->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
