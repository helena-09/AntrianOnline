<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;

class QueueController extends Controller
{
    public function generateQueue(Request $request, $service)
    {
        // Validasi nama
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Tentukan prefix C/T
        $prefix = strtoupper($service) === 'CS' ? 'C' : 'T';

        // Ambil antrian terakhir HARI INI
        $lastQueue = Queue::where('service', strtoupper($service))
            ->whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastQueue) {
            $lastNumber = intval(substr($lastQueue->queue_number, 1));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Buat nomor antrian
        $queueNumber = $prefix . $nextNumber;

        // Simpan ke database
        Queue::create([
            'queue_number' => $queueNumber,
            'name'         => $request->name,
            'service'      => strtoupper($service),
            'status'       => 'Menunggu',
        ]);

        return response()->json([
            'success' => true,
            'queue_number' => $queueNumber,
            'name' => $request->name,
        ]);
    }
}
