@extends('layouts.app')

@section('title', 'Kelola Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Kelola Barang</h1>
        <p>Tambah, ubah, dan hapus data barang.</p>
    </div>
    <a href="{{ route('admin.items.create') }}" class="btn">+ Tambah Barang</a>
</div>

<form method="GET" action="{{ route('admin.items.index') }}" class="filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang...">
    <select name="category">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Cari</button>
    @if (request()->hasAny(['q', 'category']))
        <a href="{{ route('admin.items.index') }}" class="btn btn-light">Reset</a>
    @endif
</form>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th class="num">Harga</th>
                    <th class="num">Jumlah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="thumb"></td>
                        <td><span class="chip">{{ $item->category->name }}</span></td>
                        <td>{{ $item->name }}</td>
                        <td class="num">@rupiah($item->price)</td>
                        <td class="num">
                            @if ($item->isOutOfStock())
                                <span class="chip chip-danger">Habis</span>
                            @else
                                {{ $item->stock }}
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-sm btn-outline">Edit</a>
                                <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus barang &quot;{{ addslashes($item->name) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada barang. Klik "Tambah Barang" untuk mulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $items->links() }}
@endsection
