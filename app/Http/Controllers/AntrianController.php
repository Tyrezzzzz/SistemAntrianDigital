<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AntrianController extends Controller
{
    /**
     * Tampilan utama (biasanya untuk pengambil nomor)
     */
    public function index()
    {
        return redirect('/antrian/take');
    }

    /**
     * Menangani permintaan untuk mengambil nomor antrian baru.
     */
    public function takeNumber()
    {
        // 1. Dapatkan antrian terakhir
        $lastAntrian = Antrian::orderBy('antrian_id', 'desc')->first();

        $nextNumber = 1;

        if ($lastAntrian && $lastAntrian->nomor_antrian) {
            // Asumsi format: A001. Ambil bagian setelah huruf pertama, dan konversi ke integer.
            $currentNumberInt = (int)substr($lastAntrian->nomor_antrian, 1);
            $nextNumber = $currentNumberInt + 1;
        }

        // 3. Format nomor antrian (misalnya, A001)
        $formattedNumber = 'A' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // 4. Masukkan rekaman antrian baru
        Antrian::create([
            'nomor_antrian' => $formattedNumber,
            'status' => 'waiting', // Default status is waiting
        ]);

        return redirect('/antrian/take')->with('number', $formattedNumber);
    }

    /**
     * Menampilkan panel petugas dan daftar antrian menunggu.
     */
    public function attendantPanel()
    {
        $callingAntrian = Antrian::where('status', 'calling')->first();
        $waitingList = Antrian::where('status', 'waiting')->orderBy('antrian_id', 'asc')->get();
        $doneList = Antrian::where('status', 'done')->orderBy('antrian_id', 'desc')->take(5)->get();

        return view('antrian.attendant_panel', compact('callingAntrian', 'waitingList', 'doneList'));
    }

    /**
     * Memproses panggilan nomor antrian berikutnya.
     */
    public function callNext(Request $request)
    {
        // 1. Pindahkan nomor yang sedang dipanggil ke status 'done' (jika ada)
        Antrian::where('status', 'calling')->update(['status' => 'done']);

        // 2. Ambil nomor antrian pertama yang berstatus 'waiting'
        $nextAntrian = Antrian::where('status', 'waiting')->orderBy('antrian_id', 'asc')->first();

        if ($nextAntrian) {
            // 3. Ubah status nomor antrian berikutnya menjadi 'calling'
            $nextAntrian->status = 'calling';
            $nextAntrian->save();

            // Mengembalikan nomor yang baru dipanggil untuk digunakan oleh TTS (JavaScript)
            return response()->json([
                'success' => true,
                'nomor_antrian' => $nextAntrian->nomor_antrian,
                'message' => 'Nomor antrian berikutnya berhasil dipanggil.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak ada nomor antrian yang menunggu.',
        ]);
    }

    /**
     * Menampilkan monitor publik (layar TV)
     */
    public function publicMonitor()
    {
        $callingAntrian = Antrian::where('status', 'calling')->first();
        $recentDone = Antrian::where('status', 'done')->orderBy('antrian_id', 'desc')->take(5)->get();

        return view('antrian.public_monitor', compact('callingAntrian', 'recentDone'));
    }

    /**
     * Endpoint API untuk AJAX Polling (di monitor publik)
     */
    public function getQueueData()
    {
        $callingAntrian = Antrian::where('status', 'calling')->first();
        $recentDone = Antrian::where('status', 'done')->orderBy('antrian_id', 'desc')->take(5)->get(['nomor_antrian']); // Ambil hanya kolom yang dibutuhkan

        return response()->json([
            'calling_number' => $callingAntrian->nomor_antrian ?? '---',
            'recent_done' => $recentDone,
        ]);
    }

    /**
     * Fungsi reset harian.
     */
    public function resetDay()
    {
        // Hapus semua data antrian
        Antrian::truncate();
        return redirect()->route('attendant.panel')->with('success', 'Semua antrian telah direset.');
    }
}
