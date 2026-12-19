@extends('layouts.app')

@section('title', 'Riwayat Faktur')

@section('content')
<div class="page-head">
    <div>
        <h1>{{ auth()->user()->isAdmin() ? 'Semua Faktur' : 'Riwayat Faktur' }}</h1>
        <p>Faktur yang sudah tersimpan.</p>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    @if (auth()->user()->isAdmin())
                        <th>Pelanggan</th>
                    @endif
                    <th class="num">Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                        <td>{{ $invoice->created_at->format('d/m/Y H:i') }}</td>
                        @if (auth()->user()->isAdmin())
                            <td>{{ $invoice->user->name }}</td>
                        @endif
                        <td class="num">@rupiah($invoice->total_price)</td>
                        <td class="num"><a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline">Lihat / Cetak</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada faktur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $invoices->links() }}
@endsection
