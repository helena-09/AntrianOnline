@extends('user.layout')

@section('content')

{{-- MODERN BACKGROUND & STYLE --}}
<style>
    body {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
        min-height: 100vh;
        position: relative;
    }
    
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(255, 193, 7, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(255, 193, 7, 0.08) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    
    .container {
        position: relative;
        z-index: 1;
    }
    
    .main-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .header-section {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 2rem;
        border-radius: 20px 20px 0 0;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .header-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 193, 7, 0.1);
        border-radius: 50%;
    }
    
    .header-section h2 {
        position: relative;
        z-index: 1;
        margin: 0;
        font-weight: 700;
        font-size: 1.8rem;
    }
    
    .header-section p {
        position: relative;
        z-index: 1;
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
    
    .search-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-top: -30px;
        position: relative;
        z-index: 2;
    }
    
    .form-control {
        border: 2px solid #e0e6ed;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.15);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(30, 60, 114, 0.4);
        background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
    }
    
    .filter-btn-group .btn {
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        margin-right: 0.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .filter-btn-group .btn-secondary {
        background: #e0e6ed;
        color: #1e3c72;
    }
    
    .filter-btn-group .btn-secondary:hover {
        background: #1e3c72;
        color: white;
        transform: translateY(-2px);
    }
    
    .filter-btn-group .btn-primary {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    
    .filter-btn-group .btn-success {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #1e3c72;
        font-weight: 700;
    }
    
    .filter-btn-group .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
    }
    
    .info-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 2px solid #ffc107;
        position: relative;
        overflow: hidden;
    }
    
    .info-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #1e3c72 0%, #ffc107 50%, #1e3c72 100%);
    }
    
    .info-card h4 {
        color: #1e3c72;
        font-weight: 700;
    }
    
    .qr-container {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        display: inline-block;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
    }
    
    .table thead th {
        color: white;
        font-weight: 600;
        padding: 1rem;
        border: none;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }
    
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #e0e6ed;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .table tbody tr:hover {
        background: #f8f9fa;
        transform: scale(1.01);
    }
    
    .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .badge.bg-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%) !important;
    }
    
    .badge.bg-warning {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%) !important;
        color: #1e3c72 !important;
    }
    
    .badge.bg-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }
    
    .section-title {
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-title i {
        color: #ffc107;
    }
    
    @media (max-width: 768px) {
        .header-section h2 {
            font-size: 1.5rem;
        }
        
        .filter-btn-group .btn {
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container py-5">

    {{-- HEADER CARD --}}
    <div class="main-card mb-4">
        <div class="header-section">
            <h2>
                <i class="bi bi-search-heart"></i> Cek Status Antrian
            </h2>
            <p>Masukkan nomor antrian Anda untuk melihat status terbaru secara real-time</p>
        </div>

        {{-- FORM CARI NOMOR --}}
        <div class="search-card mx-4">
            <form method="GET" action="/cek-status">
                <label class="form-label fw-bold text-dark mb-3">
                    <i class="bi bi-qr-code-scan text-primary"></i> Nomor Antrian Anda:
                </label>
                <div class="input-group">
                    <input type="text" name="nomor" class="form-control" placeholder="Contoh: C3 atau T5" required>
                    <button class="btn btn-primary">
                        <i class="bi bi-search"></i> Cek Status
                    </button>
                </div>
            </form>
        </div>

        <div class="p-4">
            {{-- FILTER BUTTONS --}}
            <div class="filter-btn-group mb-4">
                <a href="/cek-status" class="btn btn-secondary btn-sm">
                    <i class="bi bi-grid-3x3-gap"></i> Semua
                </a>
                <a href="/cek-status?filter=CS" class="btn btn-primary btn-sm">
                    <i class="bi bi-headset"></i> Customer Service
                </a>
                <a href="/cek-status?filter=Teller" class="btn btn-success btn-sm">
                    <i class="bi bi-cash-stack"></i> Teller
                </a>
            </div>

            {{-- INFORMASI ANTRIAN USER --}}
            @if($myqueue)
            <div id="myStatus" class="info-card p-4 mb-4">
                <h4 class="mb-4">
                    <i class="bi bi-person-badge-fill"></i> Informasi Antrian Anda
                </h4>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><i class="bi bi-person-fill text-primary"></i> <b>Nama:</b> {{ $myqueue->name }}</p>
                        <p class="mb-2"><i class="bi bi-gear-fill text-primary"></i> <b>Layanan:</b> {{ $myqueue->service == 'CS' ? 'Customer Service' : 'Teller' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><i class="bi bi-hash text-primary"></i> <b>Nomor Antrian:</b> <span class="fs-5 fw-bold text-primary">{{ $myqueue->queue_number }}</span></p>
                        <p class="mb-2"><i class="bi bi-clock-fill text-primary"></i> <b>Status Saat Ini:</b>
                            @if($myqueue->status == 'Menunggu')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($myqueue->status == 'Sedang Dilayani')
                                <span class="badge bg-warning text-dark">Sedang Dilayani</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr class="my-4">

                {{-- QR CODE --}}
                <h6 class="text-center fw-bold mb-3" style="color: #1e3c72;">
                    <i class="bi bi-qr-code"></i> QR Code Antrian Anda
                </h6>

                <div class="text-center">
                    <div class="qr-container">
                        {!! QrCode::size(160)->generate(url('/cek-status?nomor='.$myqueue->queue_number)) !!}
                    </div>
                </div>

                <p class="small text-muted text-center mt-3 mb-0">
                    <i class="bi bi-info-circle"></i> Scan QR code untuk memeriksa status antrian secara cepat
                </p>
            </div>
            @endif
        </div>
    </div>

    {{-- TABEL ANTRIAN --}}
    <h4 class="section-title">
        <i class="bi bi-people-fill"></i> Antrian yang Sedang Berjalan
    </h4>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th><i class="bi bi-gear-wide-connected"></i> Layanan</th>
                    <th><i class="bi bi-hash"></i> Nomor Antrian</th>
                    <th><i class="bi bi-activity"></i> Status</th>
                </tr>
            </thead>

            <tbody id="queueTable">
                @foreach($running as $q)
                <tr>
                    <td><i class="bi bi-{{ $q->service == 'CS' ? 'headset' : 'cash-coin' }} text-primary"></i> {{ $q->service }}</td>
                    <td><span class="fw-bold">{{ $q->queue_number }}</span></td>
                    <td>
                        @if($q->status == 'Menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif($q->status == 'Sedang Dilayani')
                            <span class="badge bg-warning text-dark">Sedang Dilayani</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- AJAX UPDATE TABEL --}}
<script>
setInterval(() => {
    fetch('/ajax/antrian')
        .then(response => response.json())
        .then(data => {
            let tbody = document.getElementById("queueTable");
            tbody.innerHTML = "";

            data.forEach(q => {
                let badge = "";
                if (q.status === "Menunggu") {
                    badge = '<span class="badge bg-secondary">Menunggu</span>';
                } else if (q.status === "Sedang Dilayani") {
                    badge = '<span class="badge bg-warning text-dark">Sedang Dilayani</span>';
                } else {
                    badge = '<span class="badge bg-success">Selesai</span>';
                }

                let icon = q.service === 'CS' ? 'headset' : 'cash-coin';
                let row = `
                    <tr>
                        <td><i class="bi bi-${icon} text-primary"></i> ${q.service}</td>
                        <td><span class="fw-bold">${q.queue_number}</span></td>
                        <td>${badge}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        });
}, 2000);
</script>

{{-- AJAX UPDATE STATUS USER --}}
@if(request()->filled('nomor'))
<script>
setInterval(() => {
    fetch('/ajax/myqueue?nomor={{ request("nomor") }}')
        .then(r => r.json())
        .then(q => {
            if (!q) return;

            let badge = "";
            if (q.status === "Menunggu") {
                badge = '<span class="badge bg-secondary">Menunggu</span>';
            } else if (q.status === "Sedang Dilayani") {
                badge = '<span class="badge bg-warning text-dark">Sedang Dilayani</span>';
            } else {
                badge = '<span class="badge bg-success">Selesai</span>';
            }

            document.getElementById("myStatus").innerHTML = `
                <h4 class="mb-4"><i class="bi bi-person-badge-fill"></i> Informasi Antrian Anda</h4>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-2"><i class="bi bi-person-fill text-primary"></i> <b>Nama:</b> ${q.name}</p>
                        <p class="mb-2"><i class="bi bi-gear-fill text-primary"></i> <b>Layanan:</b> ${q.service}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><i class="bi bi-hash text-primary"></i> <b>Nomor Antrian:</b> <span class="fs-5 fw-bold text-primary">${q.queue_number}</span></p>
                        <p class="mb-2"><i class="bi bi-clock-fill text-primary"></i> <b>Status Saat Ini:</b> ${badge}</p>
                    </div>
                </div>
            `;
        });
}, 2000);
</script>
@endif

@endsection