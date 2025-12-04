<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Models\Queue;
use App\Http\Controllers\QueueController;

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'loginPage']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function () {

    if (!session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    return view('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN - CUSTOMER SERVICE
|--------------------------------------------------------------------------
*/

Route::get('/admin/cs', function () {

    if (!session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $status = request('status');

    if ($status) {
        $queues = Queue::where('service', 'CS')
                        ->where('status', $status)
                        ->orderBy('id', 'asc')
                        ->get();
    } else {
        $queues = Queue::where('service', 'CS')
                        ->orderBy('id', 'asc')
                        ->get();
    }

    return view('admin.cs', compact('queues'));
});

// NEXT ANTRIAN CS
Route::post('/admin/cs/next', function () {

    $current = Queue::where('service', 'CS')
                    ->where('status', 'Sedang Dilayani')
                    ->first();

    if ($current) {
        $current->update(['status' => 'Selesai']);
    }

    $next = Queue::where('service', 'CS')
                 ->where('status', 'Menunggu')
                 ->orderBy('id', 'asc')
                 ->first();

    if ($next) {
        $next->update(['status' => 'Sedang Dilayani']);
    }

    return redirect('/admin/cs')->with('success', 'Antrian telah dilanjutkan!');
});

Route::get('/ambil-antrian/{service}', [QueueController::class, 'generateQueue']);
Route::get('/dashboard/antrian', [QueueController::class, 'todayQueues']);
Route::post('/antrian/{id}/status', [QueueController::class, 'updateStatus']);

/*
|--------------------------------------------------------------------------
| ADMIN - TELLER
|--------------------------------------------------------------------------
*/

Route::get('/admin/teller', function () {

    if (!session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $status = request('status');

    if ($status) {
        $queues = Queue::where('service', 'Teller')
                        ->where('status', $status)
                        ->orderBy('id', 'asc')
                        ->get();
    } else {
        $queues = Queue::where('service', 'Teller')
                        ->orderBy('id', 'asc')
                        ->get();
    }

    return view('admin.teller', compact('queues'));
});

// NEXT ANTRIAN TELLER
Route::post('/admin/teller/next', function () {

    $current = Queue::where('service', 'Teller')
                    ->where('status', 'Sedang Dilayani')
                    ->first();

    if ($current) {
        $current->update(['status' => 'Selesai']);
    }

    $next = Queue::where('service', 'Teller')
                 ->where('status', 'Menunggu')
                 ->orderBy('id', 'asc')
                 ->first();

    if ($next) {
        $next->update(['status' => 'Sedang Dilayani']);
    }

    return redirect('/admin/teller')->with('success', 'Antrian teller telah dilanjutkan!');
});

/*
|--------------------------------------------------------------------------
| ADMIN - RIWAYAT ANTRIAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/history', function () {

    if (!session('admin_logged_in')) {
        return redirect('/admin/login');
    }

    $tanggal = request('tanggal');

    if ($tanggal) {
        $history = Queue::where('status', 'Selesai')
                        ->whereDate('updated_at', $tanggal)
                        ->orderBy('updated_at', 'desc')
                        ->get();
    } else {
        $history = Queue::where('status', 'Selesai')
                        ->orderBy('updated_at', 'desc')
                        ->get();
    }

    return view('admin.history', compact('history'));
});

/*
|--------------------------------------------------------------------------
| DISPLAY TV
|--------------------------------------------------------------------------
*/

Route::get('/display', function () {
    return view('display.index');
});

// AJAX DATA DISPLAY
Route::get('/display-data', function () {

    // CS
    $cs = Queue::where('service', 'CS')
               ->where('status', 'Sedang Dilayani')
               ->orderBy('id', 'desc')
               ->value('queue_number');

    if (!$cs) {
        $cs = '-';
    }

    // Teller
    $teller = Queue::where('service', 'Teller')
                   ->where('status', 'Sedang Dilayani')
                   ->orderBy('id', 'desc')
                   ->value('queue_number');

    if (!$teller) {
        $teller = '-';
    }

    return response()->json([
        'cs' => $cs,
        'teller' => $teller
    ]);
});

/*
|--------------------------------------------------------------------------
| USER - HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('user.home');
});

/*
|--------------------------------------------------------------------------
| USER - AMBIL ANTRIAN
|--------------------------------------------------------------------------
*/

Route::get('/ambil-antrian', function () {
    return view('user.ambil');
});

// PROSES AMBIL ANTRIAN
Route::post('/ambil-antrian', function () {

    $name = request('name');
    $service = request('service');

    $last = Queue::where('service', $service)
                 ->orderBy('id', 'DESC')
                 ->first();

    if ($last) {
        $nextNumber = intval(substr($last->queue_number, 1)) + 1;
    } else {
        $nextNumber = 1;
    }

    $prefix = $service === 'CS' ? 'C' : 'T';
    $queue_number = $prefix . $nextNumber;

    $queue = Queue::create([
        'queue_number' => $queue_number,
        'name' => $name,
        'service' => $service,
        'status' => 'Menunggu',
    ]);

    return redirect('/ambil-antrian/sukses/' . $queue->id);
});

/*
|--------------------------------------------------------------------------
| USER - SUKSES AMBIL ANTRIAN
|--------------------------------------------------------------------------
*/

Route::get('/ambil-antrian/sukses/{id}', function ($id) {
    $queue = Queue::findOrFail($id);
    return view('user.sukses', compact('queue'));
});

/*
|--------------------------------------------------------------------------
| USER - CEK STATUS
|--------------------------------------------------------------------------
*/

Route::get('/cek-status', function () {

    $myqueue = null;

    if (request()->filled('nomor')) {
        $myqueue = Queue::where('queue_number', request('nomor'))->first();
    }

    $filter = request('filter');

    if ($filter == 'CS') {
        $running = Queue::where('service', 'CS')->orderBy('id','asc')->get();
    }
    elseif ($filter == 'Teller') {
        $running = Queue::where('service', 'Teller')->orderBy('id','asc')->get();
    }
    else {
        $running = Queue::orderBy('id','asc')->get();
    }

    return view('user.status', [
        'myqueue' => $myqueue,
        'running' => $running
    ]);
});

/*
|--------------------------------------------------------------------------
| AJAX REALTIME - UPDATE ANTRIAN SEMUA
|--------------------------------------------------------------------------
*/

Route::get('/ajax/antrian', function () {
    $data = Queue::orderBy('id','asc')->get();
    return response()->json($data);
});

/*
|--------------------------------------------------------------------------
| AJAX REALTIME - UPDATE STATUS USER
|--------------------------------------------------------------------------
*/

Route::get('/ajax/myqueue', function () {

    if (!request()->filled('nomor')) {
        return response()->json(null);
    }

    $queue = Queue::where('queue_number', request('nomor'))->first();
    return response()->json($queue);
});

/*
|--------------------------------------------------------------------------
| ⭐ TAMBAHAN: RESET ANTRIAN
|--------------------------------------------------------------------------
*/

Route::post('/admin/reset', function () {
    Queue::truncate();
    return back()->with('success', 'Antrian berhasil direset!');
});

/*
|--------------------------------------------------------------------------
| ⭐ TAMBAHAN: AJAX REALTIME KHUSUS CS
|--------------------------------------------------------------------------
*/

Route::get('/ajax/antrian/cs', function () {
    return Queue::where('service', 'CS')
                ->orderBy('id','asc')
                ->get();
});

/*
|--------------------------------------------------------------------------
| ⭐ TAMBAHAN: AJAX REALTIME KHUSUS TELLER
|--------------------------------------------------------------------------
*/

Route::get('/ajax/antrian/teller', function () {
    return Queue::where('service', 'Teller')
                ->orderBy('id','asc')
                ->get();
});

/*
|--------------------------------------------------------------------------
| ⭐ TAMBAHAN: AJAX NOTIFIKASI NASABAH BARU
|--------------------------------------------------------------------------
*/

Route::get('/ajax/antrian/new', function () {
    return Queue::orderBy('id', 'desc')->first();
});
