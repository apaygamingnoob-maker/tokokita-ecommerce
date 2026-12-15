@extends('layouts.app')

@section('title', 'Beranda - Toko Kita')

@section('content')

<style>
    .hero {
        background: linear-gradient(120deg, #176b3a, #278b50);
        border-radius: 20px;
        padding: 55px 45px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        overflow: hidden;
        margin-bottom: 35px;
    }

    .hero-content {
        max-width: 620px;
    }

    .hero h1 {
        font-size: 38px;
        line-height: 1.25;
        margin-bottom: 15px;
    }

    .hero p {
        font-size: 15px;
        line-height: 1.8;
        color: #e2f4e7;
        margin-bottom: 25px;
    }

    .hero-btn {
        display: inline-block;
        background: white;
        color: #176b3a;
        text-decoration: none;
        padding: 13px 23px;
        border-radius: 9px;
        font-weight: bold;
        transition: .25s;
    }

    .hero-btn:hover {
        background: #e8f5ec;
        transform: translateY(-3px);
    }

    .hero-icon {
        font-size: 110px;
        opacity: .9;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .section-heading h2 {
        color: #176b3a;
        font-size: 22px;
    }

    .section-link {
        color: #176b3a;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
        gap: 15px;
        margin-bottom: 40px;
    }

    .category-item {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 13px;
        padding: 22px 15px;
        text-align: center;
        text-decoration: none;
        color: #26352b;
        transition: .25s;
    }

    .category-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,.07);
        border-color: #176b3a;
    }

    .category-icon {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .category-item h3 {
        font-size: 15px;
        margin-bottom: 6px;
    }

    .category-item p {
        font-size: 12px;
        color: #888;
    }

    .benefit-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 40px;
    }

    .benefit-item {
        background: white;
        padding: 22px;
        border-radius: 13px;
        border: 1px solid #edf0ed;
    }

    .benefit-item h3 {
        color: #176b3a;
        font-size: 16px;
        margin: 10px 0 7px;
    }

    .benefit-item p {
        color: #777;
        font-size: 13px;
        line-height: 1.6;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 13px;
        overflow: hidden;
        transition: .25s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(0,0,0,.08);
    }

    .product-image {
        height: 175px;
        background: #f3f6f3;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-placeholder {
        font-size: 55px;
    }

    .product-info {
        padding: 15px;
    }

    .product-info h3 {
        font-size: 15px;
        margin-bottom: 7px;
    }

    .product-category {
        color: #888;
        font-size: 12px;
        margin-bottom: 10px;
    }

    .product-price {
        color: #176b3a;
        font-size: 17px;
        font-weight: bold;
        margin-bottom: 13px;
    }

    .product-btn {
        display: block;
        background: #176b3a;
        color: white;
        text-decoration: none;
        text-align: center;
        padding: 10px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: bold;
    }

    .product-btn:hover {
        background: #10552d;
    }

    .empty-data {
        background: white;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        color: #777;
        grid-column: 1 / -1;
    }

    @media (max-width: 600px) {
        .hero {
            padding: 35px 23px;
        }

        .hero h1 {
            font-size: 27px;
        }

        .hero-icon {
            display: none;
        }

        .section-heading h2 {
            font-size: 19px;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-image {
            height: 135px;
        }

        .product-info {
            padding: 12px;
        }

        .product-info h3 {
            font-size: 13px;
        }

        .product-price {
            font-size: 15px;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="hero">

    <div class="hero-content">

        <p style="font-size:13px; font-weight:bold; letter-spacing:1px;">
            SELAMAT DATANG DI TOKO KITA
        </p>

        <h1>
            Belanja Kebutuhan Harian Jadi Lebih Mudah!
        </h1>

        <p>
            Halo, {{ auth()->user()->name }}!
            Temukan berbagai kebutuhan sehari-hari dengan mudah
            melalui Toko Kita. Pilih produk favoritmu dan belanja
            tanpa harus keluar rumah.
        </p>

        <a href="{{ route('customer.products.index') }}" class="hero-btn">
            Mulai Belanja Sekarang →
        </a>

    </div>

    <div class="hero-icon">
        🛒
    </div>

</section>

{{-- KEUNGGULAN TOKO --}}
<div class="section-heading">
    <h2>Kenapa Belanja di Toko Kita?</h2>
</div>

<div class="benefit-grid">

    <div class="benefit-item">
        <div style="font-size:30px;">🛍️</div>
        <h3>Produk Beragam</h3>
        <p>Temukan berbagai kebutuhan rumah tangga dalam satu tempat.</p>
    </div>

    <div class="benefit-item">
        <div style="font-size:30px;">💰</div>
        <h3>Harga Terjangkau</h3>
        <p>Belanja kebutuhan sehari-hari dengan harga yang bersahabat.</p>
    </div>

    <div class="benefit-item">
        <div style="font-size:30px;">📦</div>
        <h3>Pesanan Terpantau</h3>
        <p>Pantau status pesanan melalui halaman riwayat pesanan.</p>
    </div>

    <div class="benefit-item">
        <div style="font-size:30px;">⚡</div>
        <h3>Belanja Praktis</h3>
        <p>Pilih produk, masukkan keranjang, dan lakukan checkout dengan mudah.</p>
    </div>

</div>

{{-- KATEGORI --}}
<div class="section-heading">

    <h2>Jelajahi Kategori</h2>

    <a href="{{ route('customer.products.index') }}" class="section-link">
        Lihat Semua →
    </a>

</div>

<div class="category-grid">

    @forelse ($categories as $category)

        <a href="{{ route('customer.products.index', ['category' => $category->id]) }}"
           class="category-item">

            <div class="category-icon">🛒</div>

            <h3>{{ $category->name }}</h3>

            <p>{{ $category->products_count }} produk tersedia</p>

        </a>

    @empty

        <div class="empty-data">
            Belum ada kategori produk.
        </div>

    @endforelse

</div>

{{-- PRODUK PILIHAN --}}
<div class="section-heading">

    <h2>Produk Terbaru</h2>

    <a href="{{ route('customer.products.index') }}" class="section-link">
        Lihat Semua Produk →
    </a>

</div>

<div class="product-grid">

    @forelse ($featuredProducts as $product)

        <div class="product-card">

            <div class="product-image">

                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}">
                @else
                    <div class="product-placeholder">📦</div>
                @endif

            </div>

            <div class="product-info">

                <h3>{{ $product->name }}</h3>

                <p class="product-category">
                    {{ $product->category->name ?? 'Tanpa kategori' }}
                </p>

                <div class="product-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <a href="{{ route('customer.products.index') }}"
                   class="product-btn">
                    Lihat Produk
                </a>

            </div>

        </div>

    @empty

        <div class="empty-data">
            Belum ada produk yang tersedia.
        </div>

    @endforelse

</div>

@endsection
