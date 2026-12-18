<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(): JsonResponse
    {
        // Menghitung seluruh pesanan
        $jumlahPesanan = Pesanan::count();

        // Menghitung pendapatan dari pesanan yang sudah lunas
        $totalPendapatan = Pesanan::where('status', Pesanan::LUNAS)
            ->sum('total');

        // Menghitung jumlah pesanan berdasarkan status
        $perStatus = Pesanan::select(
                'status',
                DB::raw('COUNT(*) as jumlah')
            )
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return response()->json([
            'jumlah_pesanan' => $jumlahPesanan,
            'total_pendapatan' => (int) $totalPendapatan,
            'per_status' => $perStatus,
        ]);
    }
}
