@extends('layouts.app')

@section('content')

<div class="container" style="max-width:1100px; margin:30px auto; padding:20px;">

    {{-- Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">

        <div>
            <h2 style="color:#166534; margin:0;">Detail Pesanan</h2>
            <p style="color:#64748b; margin-top:6px;">
                Informasi lengkap transaksi pelanggan Toko Kita.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           style="background:#e2e8f0; color:#334155; padding:11px 18px; border-radius:8px; text-decoration:none;">
            Kembali
        </a>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:14px; border-radius:8px; margin-bottom:20px;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin-bottom:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

        $nextStatuses = [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];
    @endphp

    {{-- Informasi pesanan --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:20px; margin-bottom:20px;">

        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

            <h3 style="margin-top:0; color:#166534;">Informasi Pesanan</h3>

            <p><strong>Nomor Pesanan:</strong><br>
                {{ $order->order_number }}
            </p>

            <p><strong>Tanggal Pesanan:</strong><br>
                {{ $order->created_at->format('d F Y, H:i') }}
            </p>

            <p><strong>Status:</strong><br>
                <span style="
                    display:inline-block;
                    padding:7px 13px;
                    border-radius:20px;
                    background:{{ $statusColors[$order->status] ?? '#e2e8f0' }};
                    color:{{ $statusTextColors[$order->status] ?? '#334155' }};
                    font-weight:600;
                ">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>
            </p>

        </div>

        <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

            <h3 style="margin-top:0; color:#166534;">Informasi Penerima</h3>

            <p><strong>Nama:</strong><br>
                {{ $order->recipient_name }}
            </p>

            <p><strong>Nomor Telepon:</strong><br>
                {{ $order->recipient_phone }}
            </p>

            <p><strong>Alamat Pengiriman:</strong><br>
                {{ $order->shipping_address }}
            </p>

            <p><strong>Catatan:</strong><br>
                {{ $order->notes ?: 'Tidak ada catatan.' }}
            </p>

        </div>

    </div>

    {{-- Informasi pelanggan --}}
    <div style="background:white; padding:22px; border-radius:12px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

        <h3 style="margin-top:0; color:#166534;">Akun Pelanggan</h3>

        <p><strong>Nama:</strong> {{ $order->user->name ?? '-' }}</p>
        <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}</p>

    </div>

    {{-- Daftar produk --}}
    <div style="background:white; padding:22px; border-radius:12px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

        <h3 style="margin-top:0; color:#166534;">Produk yang Dipesan</h3>

        <div style="overflow-x:auto;">

            <table style="width:100%; border-collapse:collapse; min-width:650px;">

                <thead style="background:#f0fdf4;">
                    <tr>
                        <th style="padding:13px; text-align:left;">No</th>
                        <th style="padding:13px; text-align:left;">Nama Produk</th>
                        <th style="padding:13px; text-align:right;">Harga</th>
                        <th style="padding:13px; text-align:center;">Jumlah</th>
                        <th style="padding:13px; text-align:right;">Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($order->items as $index => $item)
                        <tr style="border-top:1px solid #e2e8f0;">

                            <td style="padding:13px;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding:13px;">
                                {{ $item->product_name }}
                            </td>

                            <td style="padding:13px; text-align:right;">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td style="padding:13px; text-align:center;">
                                {{ $item->quantity }}
                            </td>

                            <td style="padding:13px; text-align:right; font-weight:600;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div style="display:flex; justify-content:flex-end; margin-top:20px;">
            <div style="text-align:right;">
                <p style="color:#64748b; margin-bottom:5px;">Total Pembayaran</p>
                <h2 style="color:#166534; margin:0;">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </h2>
            </div>
        </div>

    </div>

    {{-- Form perubahan status --}}
    <div style="background:white; padding:22px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.05);">

        <h3 style="margin-top:0; color:#166534;">Kelola Status Pesanan</h3>

        <p style="color:#64748b;">
            Status pesanan saat ini:
            <strong>{{ $statusLabels[$order->status] ?? ucfirst($order->status) }}</strong>
        </p>

        @if(count($nextStatuses[$order->status] ?? []) > 0)

            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">

                @csrf
                @method('PATCH')

                <label for="status" style="display:block; margin-bottom:8px; font-weight:600;">
                    Pilih Status Berikutnya
                </label>

                <select name="status" id="status" required
                        style="width:100%; max-width:350px; padding:12px; border:1px solid #cbd5e1; border-radius:8px; margin-bottom:15px;">

                    <option value="">-- Pilih Status --</option>

                    @foreach($nextStatuses[$order->status] as $nextStatus)
                        <option value="{{ $nextStatus }}">
                            {{ $statusLabels[$nextStatus] }}
                        </option>
                    @endforeach

                </select>

                <div>
                    <button type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin mengubah status pesanan ini?')"
                            style="background:#166534; color:white; border:none; padding:12px 22px; border-radius:8px; cursor:pointer;">
                        Perbarui Status
                    </button>
                </div>

            </form>

            @if(in_array('cancelled', $nextStatuses[$order->status]))
                <p style="margin-top:15px; color:#b91c1c; font-size:13px;">
                    Catatan: Jika pesanan dibatalkan, stok produk akan dikembalikan secara otomatis.
                </p>
            @endif

        @else

            <p style="background:#f1f5f9; color:#475569; padding:14px; border-radius:8px;">
                Pesanan ini sudah berstatus final dan tidak dapat diubah kembali.
            </p>

        @endif

    </div>

</div>

@endsection
