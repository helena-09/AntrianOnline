@extends('layouts.admin')

@section('content')

<style>
    .dashboard-header {
        margin-bottom: 35px;
    }

    .dashboard-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 8px;
    }

    .dashboard-header p {
        color: #64748b;
        font-size: 15px;
        margin: 0;
    }

    .card-stat {
        padding: 28px;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .card-stat-header {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .card-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-right: 15px;
    }

    .card-stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }

    .card-stat-icon.yellow {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
    }

    .card-stat-icon.green {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .card-stat h5 {
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .big-number {
        font-size: 38px;
        font-weight: 800;
        color: #1e3a8a;
        line-height: 1;
    }

    .divider {
        margin: 40px 0;
        border: 0;
        border-top: 2px solid #e2e8f0;
    }

    .table-section {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
    }

    .table-section h4 {
        font-size: 20px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .table-section h4 i {
        margin-right: 12px;
        color: #3b82f6;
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

    .badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        letter-spacing: 0.3px;
    }

    .badge.bg-secondary {
        background: #94a3b8 !important;
    }

    .badge.bg-warning {
        background: #fbbf24 !important;
        color: #78350f !important;
    }

    .badge.bg-success {
        background: #10b981 !important;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }
</style>

<div class="dashboard-header">
    <h2>Dashboard Admin</h2>
    <p>Ringkasan aktivitas antrian hari ini</p>
</div>

<div class="row">

    {{-- TOTAL ANTRIAN --}}
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="card-stat-header">
                <div class="card-stat-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <h5>Total Antrian Masuk</h5>
            </div>
            <div class="big-number">
                {{ \App\Models\Queue::count() }}
            </div>
        </div>
    </div>

    {{-- ANTRIAN CS --}}
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="card-stat-header">
                <div class="card-stat-icon yellow">
                    <i class="fas fa-headset"></i>
                </div>
                <h5>Total Antrian CS</h5>
            </div>
            <div class="big-number">
                {{ \App\Models\Queue::where('service','CS')->count() }}
            </div>
        </div>
    </div>

    {{-- ANTRIAN TELLER --}}
    <div class="col-md-4 mb-4">
        <div class="card-stat">
            <div class="card-stat-header">
                <div class="card-stat-icon green">
                    <i class="fas fa-cash-register"></i>
                </div>
                <h5>Total Antrian Teller</h5>
            </div>
            <div class="big-number">
                {{ \App\Models\Queue::where('service','Teller')->count() }}
            </div>
        </div>
    </div>

</div>

<hr class="divider">

<div class="table-section">
    <h4>
        <i class="fas fa-clock"></i>
        Antrian Terakhir Masuk
    </h4>

    <table class="table custom-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Layanan</th>
                <th>Nomor</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @php
                $last = \App\Models\Queue::orderBy('id','DESC')->limit(5)->get();
            @endphp 

            @foreach($last as $q)
                <tr>
                    <td><strong>{{ $q->name }}</strong></td>
                    <td>{{ $q->service == 'CS' ? 'Customer Service' : 'Teller' }}</td>
                    <td><strong>{{ $q->queue_number }}</strong></td>
                    <td>
                        @if($q->status == 'Menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif($q->status == 'Sedang Dilayani')
                            <span class="badge bg-warning">Sedang Dilayani</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                </tr>
            @endforeach

            @if(count($last) == 0)
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Belum ada antrian hari ini</p>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

@endsection