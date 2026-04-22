@extends('layouts.app')

@section('title', 'Transaksi - Inventory App')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Riwayat Transaksi</h1>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Transaksi
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Catatan</th>
                        <th>Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $transaction)
                        <tr>
                            <td>{{ $transactions->firstItem() + $index }}</td>
                            <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $transaction->product->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $transaction->product->code }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $transaction->getTypeBadgeClass() }}">
                                    <i class="bi bi-{{ $transaction->type === 'in' ? 'box-arrow-in-down' : 'box-arrow-up' }} me-1"></i>
                                    {{ $transaction->getTypeLabel() }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold {{ $transaction->type === 'in' ? 'text-success' : 'text-danger' }}">
                                    {{ $transaction->type === 'in' ? '+' : '-' }}{{ $transaction->quantity }}
                                </span>
                            </td>
                            <td>{{ $transaction->notes ?? '-' }}</td>
                            <td>{{ $transaction->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada transaksi. 
                                <a href="{{ route('transactions.create') }}">Buat transaksi pertama</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer bg-white">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
