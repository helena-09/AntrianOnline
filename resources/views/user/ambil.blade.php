@extends('user.layout')

@section('content')

<style>
    /* Animated Card Container */
    .antrian-container {
        max-width: 1500px;
        margin: 0 auto;
        animation: slideInUp 0.6s ease-out;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Main Card Styling */
    .antrian-card {
        background: linear-gradient(135deg, #dbeafe 0%, #f0f9ff 50%, #fef9e7 100%);
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 10px 40px rgba(59,130,246,0.2);
        border: 2px solid rgba(59,130,246,0.2);
        position: relative;
        overflow: hidden;
    }

    .antrian-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 5px;
        background: linear-gradient(90deg, #3b82f6, #fbbf24, #3b82f6);
        background-size: 200% 100%;
        animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
        0%,100% { background-position: 0 0; }
        50% { background-position: 100% 0; }
    }

    .header-section {
        text-align: center;
        margin-bottom: 2rem;
    }

    .header-icon {
        width: 80px; height: 80px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        color: white;
        box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        animation: bounce 2s ease-in-out infinite;
    }

    @keyframes bounce {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #e0e7ff, transparent);
        margin: 1.5rem 0 2rem;
    }

    /* Form Input */
    .form-group-animated {
        margin-bottom: 1.5rem;
    }

    .form-control-custom {
        border: 2px solid #93c5fd;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: .3s;
    }

    .form-control-custom:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
        outline: none;
    }

    /* Service Boxes */
    .service-info {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        padding: 1rem;
        background: linear-gradient(135deg, rgba(59,130,246,0.05), rgba(251,191,36,0.05));
        border-radius: 12px;
        border: 1px solid rgba(59,130,246,0.1);
    }

    .service-item {
        flex: 1;
        text-align: center;
        padding: 1rem;
        background: white;
        border-radius: 12px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: .25s;
    }

    .service-item:hover {
        transform: translateY(-4px);
        border-color: #3b82f6;
        box-shadow: 0 6px 16px rgba(59,130,246,0.2);
    }

    .service-item.selected {
        border-color: #3b82f6;
        background: #eef6ff;
    }

    .service-item i {
        font-size: 28px;
        color: #3b82f6;
        margin-bottom: 8px;
    }

    /* Submit Button */
    .btn-submit {
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        border: none;
        border-radius: 12px;
        padding: 14px 40px;
        font-size: 1.1rem;
        font-weight: 700;
        color: white;
        box-shadow: 0 8px 20px rgba(59,130,246,0.3);
        transition: .3s;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(59,130,246,0.4);
    }

</style>

<div class="container mt-4">
    <div class="antrian-container">
        <div class="antrian-card">

            {{-- HEADER --}}
            <div class="header-section">
                <div class="header-icon">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>
                <h2 class="header-title">Ambil Nomor Antrian</h2>
                <p class="header-subtitle">Silakan isi data Anda dan pilih layanan</p>
            </div>

            <div class="divider"></div>

            {{-- FORM --}}
            <form action="/ambil-antrian" method="POST">
                @csrf

                {{-- INPUT NAMA --}}
                <div class="form-group-animated">
                    <label class="form-label-custom">
                        <i class="bi bi-person-fill"></i> Nama Nasabah
                    </label>
                    <input type="text" name="name" class="form-control form-control-custom" required placeholder="Masukkan nama lengkap Anda">
                </div>

                {{-- SERVICE SELECT REPLACED --}}
                <input type="hidden" name="service" id="serviceInput" required>

                {{-- PILIHAN LAYANAN --}}
                <label class="form-label-custom">
                    <i class="bi bi-grid-3x3-gap-fill"></i> Pilih Layanan
                </label>

                <div class="service-info">
                    <div class="service-item" onclick="selectService('CS', this)">
                        <i class="bi bi-headset"></i>
                        <div class="service-name">Customer Service</div>
                    </div>

                    <div class="service-item" onclick="selectService('Teller', this)">
                        <i class="bi bi-cash-stack"></i>
                        <div class="service-name">Teller</div>
                    </div>
                </div>

                {{-- SUBMIT --}}
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-submit">
                        <i class="bi bi-qr-code-scan"></i> Ambil Nomor Sekarang
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- SERVICE SELECT SCRIPT --}}
<script>
function selectService(service, el) {
    document.getElementById('serviceInput').value = service;

    // Remove previous selection
    document.querySelectorAll('.service-item').forEach(x => x.classList.remove('selected'));

    // Mark new selection
    el.classList.add('selected');
}
</script>

@endsection
