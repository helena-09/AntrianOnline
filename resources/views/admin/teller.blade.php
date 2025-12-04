@extends('layouts.admin')

@section('content')

<style>
    body {
        background: #f8fafc !important;
    }
    
    .queue-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        padding: 2rem 2.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 2rem;
    }
    
    .header-left h2 {
        color: #ffffff;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
        font-size: 1.875rem;
        letter-spacing: -0.025em;
    }
    
    .header-subtitle {
        color: rgba(255, 255, 255, 0.85);
        margin: 0;
        font-size: 0.95rem;
        font-weight: 400;
    }
    
    .header-stats {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    
    .stat-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        padding: 1rem 1.75rem;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        min-width: 120px;
    }
    
    .stat-label {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.75);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: white;
        line-height: 1;
    }
    
    .control-panel {
        background: #ffffff;
        padding: 1.5rem 2rem;
        border-radius: 12px;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
        border: 1px solid #e5e7eb;
    }
    
    .filter-wrapper {
        flex: 1;
        min-width: 250px;
        max-width: 300px;
    }
    
    .filter-wrapper select {
        width: 100%;
        border: 1.5px solid #d1d5db;
        border-radius: 8px;
        padding: 0.65rem 1rem;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: #ffffff;
        color: #374151;
    }
    
    .filter-wrapper select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .btn-next-queue {
        background: #2563eb;
        color: white;
        border: none;
        padding: 0.65rem 1.75rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    
    .btn-next-queue:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    .btn-reset {
        background: #dc2626;
        color: white;
        border: none;
        padding: 0.65rem 1.75rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    
    .btn-reset:hover {
        background: #b91c1c;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    .table-container {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
    }
    
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    
    .modern-table thead {
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .modern-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.875rem;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .modern-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        color: #1f2937;
        font-size: 0.95rem;
    }
    
    .modern-table tbody tr:hover {
        background: #f9fafb;
    }
    
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
</style>

<div class="queue-header">
    <div class="header-content">
        <div class="header-left">
            <h2>Antrian Teller</h2>
            <p class="header-subtitle">Kelola transaksi dan layanan teller secara efisien</p>
        </div>

        <div class="header-stats">
            <div class="stat-card">
                <div class="stat-label">Menunggu</div>
                <div id="waitingCount" class="stat-value">{{ $queues->where('status','Menunggu')->count() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Dilayani</div>
                <div id="servingCount" class="stat-value">{{ $queues->where('status','Sedang Dilayani')->count() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Selesai</div>
                <div id="doneCount" class="stat-value">{{ $queues->where('status','Selesai')->count() }}</div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="control-panel">
    <div class="filter-wrapper">
        <form method="GET">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu">Menunggu</option>
                <option value="Sedang Dilayani">Sedang Dilayani</option>
                <option value="Selesai">Selesai</option>
            </select>
        </form>
    </div>

    <form action="/admin/teller/next" method="POST">
        @csrf
        <button class="btn-next-queue">Lanjutkan Antrian</button>
    </form>

    <form action="/admin/reset" method="POST">
        @csrf
        <button class="btn-reset">Reset Antrian</button>
    </form>
</div>

<div class="table-container">
    <table class="table modern-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor Antrian</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody id="queueTable">
            @foreach($queues as $q)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $q->name }}</td>
                <td>{{ $q->queue_number }}</td>
                <td>{{ $q->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
let lastID = {{ $queues->max('id') ?? 0 }};

function loadData() {

    fetch('/ajax/antrian/teller')
        .then(res => res.json())
        .then(data => {

            let table = "";
            let waiting = 0, serving = 0, done = 0;

            data.forEach((q, i) => {

                // NOTIFIKASI NASABAH BARU
                if (q.id > lastID) {
                    alert("🔔 Nasabah baru Teller: " + q.queue_number);
                    lastID = q.id;
                }

                if (q.status === "Menunggu") waiting++;
                if (q.status === "Sedang Dilayani") serving++;
                if (q.status === "Selesai") done++;

                table += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${q.name}</td>
                        <td>${q.queue_number}</td>
                        <td>${q.status}</td>
                    </tr>
                `;
            });

            document.getElementById("queueTable").innerHTML = table;
            document.getElementById("waitingCount").innerHTML = waiting;
            document.getElementById("servingCount").innerHTML = serving;
            document.getElementById("doneCount").innerHTML = done;
        });
}

setInterval(loadData, 3000);
</script>

@endsection