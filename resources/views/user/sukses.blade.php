<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Nomor Antrian</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>

    <style>
        /* BACKGROUND YANG BISA KAMU UBAH SENDIRI */
        body {
            background: #eef2f7; /* ganti sesuka hati */
            padding-bottom: 40px;
            font-family: 'Segoe UI', sans-serif;
        }

        .ticket {
            max-width: 500px;
            margin: auto;
            margin-top: 50px;
            padding: 28px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }

        .queue-number {
            font-size: 75px;
            font-weight: 800;
            color: #1a73e8;
            margin-top: -10px;
            letter-spacing: 2px;
        }

        .btn-custom {
            width: 180px;
        }

        .qr-title {
            color: #0d6efd;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div id="ticketArea" class="ticket shadow text-center">

    <h3 class="fw-bold mb-1">
        <i class="bi bi-person-circle text-primary"></i> {{ $queue->name }}
    </h3>
    <p class="text-muted">Nomor Antrian Anda:</p>

    <div class="queue-number">{{ $queue->queue_number }}</div>

    <p class="mt-3">
        <i class="bi bi-grid text-primary"></i>
        <b>{{ $queue->service == 'CS' ? 'Customer Service' : 'Teller' }}</b>
    </p>

    <hr class="my-4">

    <h6 class="qr-title"><i class="bi bi-qr-code"></i> QR Code Status Antrian</h6>

    <div class="mt-3">
        {!! QrCode::size(170)->generate(url('/cek-status?nomor='.$queue->queue_number)) !!}
    </div>

    <p class="small mt-2 text-muted">
        Scan untuk cek status antrian Anda kapan saja.
    </p>

</div>

<!-- Tombol Aksi -->
<div class="text-center mt-4">

    <button onclick="window.print()" class="btn btn-secondary btn-custom me-2">
        <i class="bi bi-printer"></i> Print
    </button>

    <button onclick="downloadPDF()" class="btn btn-success btn-custom">
        <i class="bi bi-download"></i> Download PDF
    </button>

</div>

<!-- Tombol Navigasi -->
<div class="text-center mt-3 mb-5">
    <a href="/cek-status" class="btn btn-info text-white btn-custom me-2">
        <i class="bi bi-search"></i> Cek Status
    </a>

    <a href="/ambil-antrian" class="btn btn-dark btn-custom">
        <i class="bi bi-plus-circle"></i> Ambil Lagi
    </a>
</div>

<script>
async function downloadPDF() {
    const { jsPDF } = window.jspdf;
    let area = document.getElementById("ticketArea");

    html2canvas(area).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const pdf = new jsPDF("p", "mm", "a4");

        let width = pdf.internal.pageSize.getWidth();
        let height = canvas.height * width / canvas.width;

        pdf.addImage(imgData, "PNG", 0, 10, width, height);
        pdf.save("Tiket-Antrian.pdf");
    });
}
</script>

</body>
</html>
