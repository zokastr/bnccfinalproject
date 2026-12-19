@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Katalog Barang</h1>
        <p>Pilih barang lalu tambahkan ke faktur.</p>
    </div>
    @if (! auth()->user()->isAdmin())
        <a href="{{ route('invoices.create') }}" class="btn">Buka Faktur @if ($cartCount > 0)<span class="badge-count">{{ $cartCount }}</span>@endif</a>
    @endif
</div>

<form method="GET" action="{{ route('catalog') }}" class="filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang...">
    <select name="category">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Cari</button>
    @if (request()->hasAny(['q', 'category']))
        <a href="{{ route('catalog') }}" class="btn btn-light">Reset</a>
    @endif
</form>

@if ($items->isEmpty())
    <div class="card empty">Belum ada barang yang cocok.</div>
@else
    <div class="grid">
        @foreach ($items as $item)
            <div class="card product {{ $item->isOutOfStock() ? 'sold-out' : '' }}">
                <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" loading="lazy">
                <div class="body">
                    <div><span class="chip">{{ $item->category->name }}</span></div>
                    <div class="name">{{ $item->name }}</div>
                    <div class="price">@rupiah($item->price)</div>
                    <div class="stock">
                        @if ($item->isOutOfStock())
                            <span class="chip chip-danger">Habis</span>
                        @else
                            Jumlah tersedia: <strong>{{ $item->stock }}</strong>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('cart.add', $item) }}">
                        @csrf
                        @if ($item->isOutOfStock())
                            <button type="button" class="btn btn-block" disabled>Tambah ke Faktur</button>
                            <div class="sold-out-msg">{{ \App\Models\Item::OUT_OF_STOCK_MESSAGE }}</div>
                        @else
                            <button type="submit" class="btn btn-block">Tambah ke Faktur</button>
                        @endif
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{ $items->links() }}
@endif
@endsection
