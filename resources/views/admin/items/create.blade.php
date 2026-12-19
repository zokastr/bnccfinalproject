@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Tambah Barang</h1>
        <p>Masukkan data barang baru beserta fotonya.</p>
    </div>
</div>

<div class="card" style="max-width: 820px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.items._form')
        </form>
    </div>
</div>
@endsection
