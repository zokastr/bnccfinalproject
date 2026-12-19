@extends('layouts.app')

@section('title', 'Faktur ' . $invoice->invoice_number)

@section('content')
<div class="page-head no-print">
    <div>
        <h1>Cetak Faktur</h1>
        <p>Periksa faktur di bawah ini, lalu cetak.</p>
    </div>
    <div class="actions">
        <button type="button" class="btn" onclick="window.print()">Cetak Faktur</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-light">Riwayat Faktur</a>
        <a href="{{ route('catalog') }}" class="btn btn-light">Katalog</a>
    </div>
</div>

<div class="card receipt">
    <div class="card-body">
        <div class="receipt-head">
            <div>
                <h1>PT ChipiChapa</h1>
                <div class="text-muted">Faktur Penjualan</div>
            </div>
            <div style="text-align:right">
                <div class="text-muted">No. Invoice</div>
                <div style="font-size:1.25rem;font-weight:800">{{ $invoice->invoice_number }}</div>
                <div class="text-muted">{{ $invoice->created_at->format('d/m/Y H:i') }}</div>
            </div>
        </div>

        <dl class="meta">
            <dt>Pelanggan</dt>
            <dd>{{ $invoice->user->name }}</dd>
            <dt>No. Handphone</dt>
            <dd>{{ $invoice->user->phone }}</dd>
            <dt>Alamat Pengiriman</dt>
            <dd>{{ $invoice->shipping_address }}</dd>
            <dt>Kode Pos</dt>
            <dd>{{ $invoice->postal_code }}</dd>
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Nama Barang &amp; Kuantitas</th>
                        <th class="num">Harga</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->lines as $line)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $line->category_name }}</td>
                            <td>{{ $line->item_name }} x{{ $line->quantity }}</td>
                            <td class="num">@rupiah($line->price)</td>
                            <td class="num">@rupiah($line->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total-box">
            <span class="label">Total</span>
            <span class="amount">@rupiah($invoice->total_price)</span>
        </div>
        <div class="formula">Total = &Sigma; (harga &times; kuantitas)</div>

        <div class="receipt-foot">Terima kasih telah berbelanja di PT ChipiChapa.</div>
    </div>
</div>
@endsection
