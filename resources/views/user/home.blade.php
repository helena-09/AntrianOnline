@extends('user.layout')

@section('content')

<style>
    /* Background Modern & Clean */
    body {
        background: linear-gradient(135deg, #eff6ff 0%, #ffffff 50%, #fffbeb 100%);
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
            radial-gradient(circle at 15% 25%, rgba(37, 99, 235, 0.08) 0%, transparent 50%),
            radial-gradient(circle at 85% 75%, rgba(251, 191, 36, 0.08) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    
    .container {
        position: relative;
        z-index: 1;
    }
    
    /* Header Styling - Elegant & Professional */
    .header-section {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 50%, #60a5fa 100%);
        padding: 3rem 2rem;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(37, 99, 235, 0.25);
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }
    
    .header-section::before {
        content: '';
        position: absolute;
        top: -60%;
        right: -15%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .header-section::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        50% { transform: translate(20px, 20px) rotate(10deg); }
    }
    
    .header-title {
        color: #ffffff;
        font-weight: 800;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
        position: relative;
        font-size: 2.2rem;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .header-subtitle {
        color: #fbbf24;
        font-weight: 800;
        letter-spacing: 2px;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        position: relative;
        font-size: 1.5rem;
    }

    /* ==============================
       CARD BESAR AMBIL & CEK STATUS - SEJAJAR
       ============================== */
    .action-cards-container {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
        padding: 0 1rem;
    }

    .action-card {
        flex: 0 1 380px;
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
        cursor: pointer;
        transition: all .3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 3px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 100%);
        opacity: 0;
        transition: opacity .3s ease;
    }

    /* Card Ambil Antrian - Biru */
    .action-card.blue {
        border-color: #dbeafe;
        background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
    }

    .action-card.blue:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 45px rgba(37, 99, 235, 0.25);
        border-color: #2563eb;
    }

    .action-card.blue .action-icon {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        color: white;
    }

    /* Card Cek Status - Kuning */
    .action-card.yellow {
        border-color: #fef3c7;
        background: linear-gradient(135deg, #ffffff 0%, #fffbeb 100%);
    }

    .action-card.yellow:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 45px rgba(251, 191, 36, 0.25);
        border-color: #fbbf24;
    }

    .action-card.yellow .action-icon {
        background: linear-gradient(135deg, #fbbf24 0%, #fcd34d 100%);
        color: #1e40af;
    }

    .action-card:hover::before {
        opacity: 1;
    }

    .action-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        font-size: 36px;
        margin: 0 auto 1.5rem;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: transform .3s ease;
    }

    .action-card:hover .action-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .action-card h2 {
        font-size: 1.9rem;
        font-weight: 800;
        color: #1e40af;
        margin-bottom: .5rem;
        letter-spacing: 0.5px;
    }

    .action-subtitle {
        color: #6b7280;
        font-size: 1rem;
        font-weight: 500;
    }
    
    /* Section Title */
    .section-title {
        color: #1e40af;
        font-weight: 800;
        text-align: center;
        margin-bottom: 2.5rem;
        font-size: 2rem;
        position: relative;
        padding-bottom: 1rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #2563eb, #fbbf24);
        border-radius: 2px;
    }

    /* Service Cards */
    .service-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        height: 100%;
        box-shadow: 0 6px 25px rgba(37, 99, 235, 0.1);
        border: 2px solid #e0e7ff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .service-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #2563eb, #fbbf24);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(37, 99, 235, 0.2);
        border-color: #2563eb;
    }

    .service-card:hover::after {
        transform: scaleX(1);
    }

    .service-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-size: 28px;
        margin-right: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 6px 15px rgba(37, 99, 235, 0.2);
        transition: transform .3s ease;
    }

    .service-card:hover .service-icon {
        transform: scale(1.1);
    }

    .icon-savings { 
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); 
        color: white; 
    }
    .icon-closure { 
        background: linear-gradient(135deg, #fbbf24 0%, #fcd34d 100%); 
        color: #1e40af; 
    }
    .icon-deposit { 
        background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%); 
        color: white; 
    }
    .icon-credit { 
        background: linear-gradient(135deg, #2563eb 0%, #60a5fa 100%); 
        color: white; 
    }
    .icon-info { 
        background: linear-gradient(135deg, #fcd34d 0%, #fde68a 100%); 
        color: #1e40af; 
    }

    .card-title-custom {
        color: #1e40af;
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 0;
        line-height: 1.3;
        letter-spacing: 0.3px;
    }

    .card-list {
        margin-top: 1.2rem;
        padding-left: 1.25rem;
        color: #64748b;
        font-size: 0.98rem;
        line-height: 2;
    }

    .card-list li {
        padding: 0.2rem 0;
        transition: color .2s ease;
    }

    .card-list li:hover {
        color: #2563eb;
    }

    .card-list li::marker {
        color: #2563eb;
        font-weight: bold;
    }

    .card-text-custom {
        color: #64748b;
        font-size: 0.98rem;
        line-height: 1.8;
        margin-top: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-title {
            font-size: 1.8rem;
        }
        
        .header-subtitle {
            font-size: 1.2rem;
        }

        .action-cards-container {
            flex-direction: column;
            align-items: center;
        }

        .action-card {
            max-width: 100%;
        }
    }
</style>

<div class="container mt-4">

    {{-- HEADER --}}
    <div class="header-section text-center">
        <h2 class="header-title">Selamat Datang di Sistem Antrian</h2>
        <h4 class="header-subtitle mt-2">BPR GRESIK</h4>
    </div>

    {{-- =============================== --}}
    {{-- CARD AMBIL & CEK STATUS (SEJAJAR) --}}
    {{-- =============================== --}}
    <div class="action-cards-container">
        <div class="action-card blue" onclick="window.location='/ambil-antrian'">
            <div class="action-icon">
                <i class="bi bi-ticket-perforated-fill"></i>
            </div>
            <h2>AMBIL ANTRIAN</h2>
            <div class="action-subtitle">Dapatkan nomor layanan Anda</div>
        </div>

        <div class="action-card yellow" onclick="window.location='/cek-status'">
            <div class="action-icon">
                <i class="bi bi-search-heart-fill"></i>
            </div>
            <h2>CEK STATUS</h2>
            <div class="action-subtitle">Lihat posisi antrian Anda</div>
        </div>
    </div>

    {{-- LAYANAN BANK --}}
    <h4 class="section-title">Layanan BPR Gresik</h4>

    <div class="row justify-content-center">

        {{-- TABUNGAN --}}
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="service-icon icon-savings">
                        <i class="bi bi-piggy-bank-fill"></i>
                    </div>
                    <h5 class="card-title-custom">Pembukaan Tabungan</h5>
                </div>
                <ul class="card-list">
                    <li>Tabungan Umum</li>
                    <li>Tabungan Kotak</li>
                    <li>Tabungan SIMPEL</li>
                    <li>Tabungan QRIS</li>
                </ul>
            </div>
        </div>

        {{-- PENUTUPAN TABUNGAN --}}
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="service-icon icon-closure">
                        <i class="bi bi-file-earmark-x-fill"></i>
                    </div>
                    <h5 class="card-title-custom">Penutupan Tabungan</h5>
                </div>
                <p class="card-text-custom">Layanan penutupan rekening tabungan aktif.</p>
            </div>
        </div>

        {{-- DEPOSITO --}}
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="service-icon icon-deposit">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    <h5 class="card-title-custom">Deposito</h5>
                </div>
                <ul class="card-list">
                    <li>Pembukaan Deposito</li>
                    <li>Pencairan Deposito</li>
                </ul>
            </div>
        </div>

        {{-- KREDIT --}}
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="service-icon icon-credit">
                        <i class="bi bi-wallet-fill"></i>
                    </div>
                    <h5 class="card-title-custom">Kredit</h5>
                </div>
                <ul class="card-list">
                    <li>Kredit Umum</li>
                    <li>Kredit Pegawai</li>
                    <li>Kredit ASN</li>
                    <li>Kredit Haji</li>
                </ul>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="col-md-4 mb-4">
            <div class="service-card">
                <div class="d-flex align-items-center mb-2">
                    <div class="service-icon icon-info">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <h5 class="card-title-custom">Informasi Lain</h5>
                </div>
                <p class="card-text-custom">Silakan menuju CS untuk bantuan informasi lainnya.</p>
            </div>
        </div>

    </div>

</div>

@endsection