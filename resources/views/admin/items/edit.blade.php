@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="page-head">
    <div>
        <h1>Edit Barang</h1>
        <p>Perbarui data barang <strong>{{ $item->name }}</strong>.</p>
    </div>
</div>

<div class="card" style="max-width: 820px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('admin.items._form')
        </form>
    </div>
</div>
@endsection
