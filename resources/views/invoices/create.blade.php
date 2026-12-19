@extends('layouts.app')

@section('title', 'Faktur')

@section('content')
<div class="page-head">
    <div>
        <h1>Faktur</h1>
        <p>Atur kuantitas, isi alamat pengiriman, lalu simpan faktur.</p>
    </div>
    <a href="{{ route('catalog') }}" class="btn btn-light">&larr; Lanjut Belanja</a>
</div>

@if ($errors->has('stock'))
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->get('stock') as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="two-col">
    <div class="card">
        <form id="invoice-form" method="POST" action="{{ route('invoices.store') }}" novalidate>
            @csrf

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Nama Barang</th>
                            <th class="num">Harga</th>
                            <th>Kuantitas</th>
                            <th class="num">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lines as $line)
                            @php($item = $line['item'])
                            <tr data-price="{{ $item->price }}">
                                <td><span class="chip">{{ $item->category->name }}</span></td>
                                <td>
                                    {{ $item->name }}
                                    @if ($item->isOutOfStock())
                                        <div class="text-danger" style="font-size:.82rem">{{ \App\Models\Item::OUT_OF_STOCK_MESSAGE }}</div>
                                    @elseif ($line['quantity'] > $item->stock)
                                        <div class="text-danger" style="font-size:.82rem">Stok tersisa {{ $item->stock }}. Kurangi kuantitas.</div>
                                    @endif
                                </td>
                                <td class="num">@rupiah($item->price)</td>
                                <td>
                                    <input type="number" class="qty-input" name="quantities[{{ $item->id }}]"
                                           value="{{ old('quantities.' . $item->id, $line['quantity']) }}"
                                           min="0" max="{{ max($item->stock, 0) }}" step="1">
                                </td>
                                <td class="num js-subtotal">@rupiah($line['subtotal'])</td>
                                <td>
                                    <button type="submit" form="remove-{{ $item->id }}" class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="total-box">
                <span class="label">Total harga semua barang</span>
                <span class="amount" id="grand-total">@rupiah($total)</span>
            </div>
            <div class="formula">Total = &Sigma; (harga &times; kuantitas) dari setiap barang</div>

            <div style="padding: 0 14px 18px; text-align:right">
                <button type="submit" formaction="{{ route('cart.update') }}" class="btn btn-light">Perbarui Jumlah</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-body">
            <h2>Pengiriman</h2>

            <div class="form-group {{ $errors->has('shipping_address') ? 'has-error' : '' }}">
                <label for="shipping_address">Alamat Pengiriman</label>
                <textarea id="shipping_address" name="shipping_address" form="invoice-form" minlength="10" maxlength="100" required>{{ old('shipping_address') }}</textarea>
                <div class="hint">Minimal 10 huruf, maksimal 100 huruf.</div>
                @error('shipping_address') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group {{ $errors->has('postal_code') ? 'has-error' : '' }}">
                <label for="postal_code">Kode Pos</label>
                <input type="text" id="postal_code" name="postal_code" form="invoice-form" value="{{ old('postal_code') }}"
                       inputmode="numeric" pattern="[0-9]{5}" maxlength="5" placeholder="12345" required>
                <div class="hint">Harus 5 digit angka.</div>
                @error('postal_code') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <button type="submit" form="invoice-form" class="btn btn-block">Simpan &amp; Buat Faktur</button>
        </div>
    </div>
</div>

{{-- Form hapus terpisah (tidak boleh bersarang di dalam form faktur) --}}
@foreach ($lines as $line)
    <form id="remove-{{ $line['item']->id }}" method="POST" action="{{ route('cart.remove', $line['item']->id) }}">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection

@push('scripts')
<script>
    // Hitung ulang subtotal & total langsung di browser saat kuantitas diubah.
    // Angka final tetap dihitung ulang oleh server saat faktur disimpan.
    (function () {
        var rows = document.querySelectorAll('tr[data-price]');
        var totalEl = document.getElementById('grand-total');

        function rupiah(n) {
            return 'Rp. ' + Math.round(n).toLocaleString('id-ID');
        }

        function recalc() {
            var total = 0;
            rows.forEach(function (row) {
                var price = parseInt(row.dataset.price, 10) || 0;
                var qty = parseInt(row.querySelector('.qty-input').value, 10) || 0;
                var subtotal = price * Math.max(qty, 0);
                row.querySelector('.js-subtotal').textContent = rupiah(subtotal);
                total += subtotal;
            });
            totalEl.textContent = rupiah(total);
        }

        document.querySelectorAll('.qty-input').forEach(function (input) {
            input.addEventListener('input', recalc);
        });
    })();
</script>
@endpush
