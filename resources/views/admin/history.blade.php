@extends('layouts.admin')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1e3a8a;
        margin: 0;
    }

    .filter-card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 25px;
        max-width: 400px;
    }

    .filter-card label {
        font-weight: 600;
        color: #475569;
        font-size: 14px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-card label i {
        color: #3b82f6;
    }

    .custom-date-input {
        padding: 10px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #334155;
        transition: all 0.3s ease;
        width: 100%;
        background: white;
    }

    .custom-date-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .btn-filter {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        margin-top: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    }

    .btn-filter i {
        font-size: 16px;
    }

    .table-container {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .custom-table {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        margin: 0;
    }

    .custom-table thead {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    }

    .custom-table thead th {
        color: white;
        font-weight: 600;
        font-size: 14px;
        padding: 16px;
        border: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .custom-table tbody td {
        padding: 16px;
        vertical-align: middle;
        color: #334155;
        font-size: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }

    .custom-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.4;
    }

    .empty-state p {
        font-size: 16px;
        margin: 0;
    }

    .queue-number {
        font-weight: 700;
        color: #1e3a8a;
        font-size: 15px;
    }

    .service-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        letter-spacing: 0.3px;
        display: inline-block;
    }

    .service-badge.cs {
        background: #fef3c7;
        color: #92400e;
    }

    .service-badge.teller {
        background: #d1fae5;
        color: #065f46;
    }

    .date-text {
        color: #64748b;
        font-size: 13px;
    }
</style>

<div class="page-header">
    <h2>Riwayat Antrian</h2>
</div>

{{-- FILTER TANGGAL --}}
<div class="filter-card">
    <form method="GET">
        <label>
            <i class="fas fa-calendar-alt"></i>
            Filter Tanggal
        </label>
        <input type="date" class="form-control custom-date-input" name="tanggal" value="{{ request('tanggal') }}">
        <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i>
            Tampilkan
        </button>
    </form>
</div>

{{-- TABEL --}}
<div class="table-container">
    <table class="table custom-table">
        <thead>
            <tr>
                <th width="80">No</th>
                <th>Nama</th>
                <th width="150">Nomor Antrian</th>
                <th width="180">Layanan</th>
                <th width="200">Tanggal Selesai</th>
            </tr>
        </thead>

        <tbody>
            @forelse($history as $h)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $h->name }}</strong></td>
                <td><span class="queue-number">{{ $h->queue_number }}</span></td>
                <td>
                    @if($h->service == 'CS')
                        <span class="service-badge cs">Customer Service</span>
                    @else
                        <span class="service-badge teller">Teller</span>
                    @endif
                </td>
                <td><span class="date-text">{{ $h->updated_at->format('d M Y, H:i') }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <i class="fas fa-history"></i>
                        <p>Belum ada riwayat antrian</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection