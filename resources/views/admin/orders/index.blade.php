@extends('layouts.app')

@section('content')

<div class="container" style="max-width: 1200px; margin: 30px auto; padding: 20px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2 style="margin:0; color:#166534;">Manajemen Pesanan</h2>
            <p style="color:#64748b; margin-top:6px;">
                Kelola dan pantau seluruh pesanan pelanggan Toko Kita.
            </p>
        </div>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form pencarian dan filter --}}
    <div style="background:white; padding:20px; border-radius:12px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

        <form action="{{ route('admin.orders.index') }}" method="GET"
              style="display:flex; gap:12px; flex-wrap:wrap;">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nomor pesanan atau nama pelanggan..."
                style="flex:1; min-width:220px; padding:12px; border:1px solid #cbd5e1; border-radius:8px;"
            >

            <select
                name="status"
                style="min-width:180px; padding:12px; border:1px solid #cbd5e1; border-radius:8px;"
            >
                <option value="">Semua Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="shipped" {{ $status === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <button type="submit"
                    style="background:#166534; color:white; border:none; padding:12px 22px; border-radius:8px; cursor:pointer;">
                Cari
            </button>

            <a href="{{ route('admin.orders.index') }}"
               style="background:#e2e8f0; color:#334155; padding:12px 18px; border-radius:8px; text-decoration:none;">
                Reset
            </a>

        </form>
    </div>

    {{-- Tabel pesanan --}}
    <div style="background:white; border-radius:12px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,.05);">

        <table style="width:100%; border-collapse:collapse; min-width:850px;">

            <thead style="background:#f0fdf4;">
                <tr>
                    <th style="padding:15px; text-align:left;">No</th>
                    <th style="padding:15px; text-align:left;">Nomor Pesanan</th>
                    <th style="padding:15px; text-align:left;">Pelanggan</th>
                    <th style="padding:15px; text-align:left;">Tanggal</th>
                    <th style="padding:15px; text-align:left;">Total</th>
                    <th style="padding:15px; text-align:left;">Status</th>
                    <th style="padding:15px; text-align:center;">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $index => $order)

                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'processing' => 'Diproses',
                            'shipped' => 'Dikirim',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                        ];

                        $statusColors = [
                            'pending' => '#fef3c7',
                            'processing' => '#dbeafe',
                            'shipped' => '#e0e7ff',
                            'completed' => '#dcfce7',
                            'cancelled' => '#fee2e2',
                        ];

                        $statusTextColors = [
                            'pending' => '#92400e',
                            'processing' => '#1d4ed8',
                            'shipped' => '#4338ca',
                            'completed' => '#166534',
                            'cancelled' => '#991b1b',
                        ];
                    @endphp

                    <tr style="border-top:1px solid #e2e8f0;">

                        <td style="padding:15px;">
                            {{ $orders->firstItem() + $index }}
                        </td>

                        <td style="padding:15px; font-weight:600; color:#166534;">
                            {{ $order->order_number }}
                        </td>

                        <td style="padding:15px;">
                            <div style="font-weight:600;">
                                {{ $order->user->name ?? $order->recipient_name }}
                            </div>
                            <small style="color:#64748b;">
                                {{ $order->user->email ?? '-' }}
                            </small>
                        </td>

                        <td style="padding:15px;">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td style="padding:15px; font-weight:600;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td style="padding:15px;">
                            <span style="
                                display:inline-block;
                                padding:6px 12px;
                                border-radius:20px;
                                font-size:12px;
                                font-weight:600;
                                background:{{ $statusColors[$order->status] ?? '#e2e8f0' }};
                                color:{{ $statusTextColors[$order->status] ?? '#334155' }};
                            ">
                                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                            </span>
                        </td>

                        <td style="padding:15px; text-align:center;">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               style="background:#166534; color:white; padding:8px 14px; border-radius:6px; text-decoration:none; font-size:13px;">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="padding:35px; text-align:center; color:#64748b;">
                            Belum ada pesanan yang ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div style="margin-top:20px;">
        {{ $orders->links() }}
    </div>

</div>

@endsection
