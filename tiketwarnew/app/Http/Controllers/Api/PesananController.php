<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesananResource;
use App\Models\Konser;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan semua pesanan terbaru (khusus admin).
    public function index()
    {
        return PesananResource::collection(
            Pesanan::latest()->get()
        );
    }

    // Membuat pesanan baru.
    public function store(Request $request, Konser $konser): JsonResponse
    {
        $data = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100'],
            'jumlah'       => ['required', 'integer', 'min:1'],
        ]);

        $pesanan = DB::transaction(function () use ($konser, $data) {
            $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

            if ($data['jumlah'] > $terkunci->sisa) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
                ]);
            }

            $pesanan = Pesanan::create([
                'konser_id'    => $terkunci->id,
                'nama_pemesan' => $data['nama_pemesan'],
                'email'        => $data['email'],
                'jumlah'       => $data['jumlah'],
                'harga_satuan' => $terkunci->harga,
                'total'        => $terkunci->harga * $data['jumlah'],
                'status'       => Pesanan::MENUNGGU_BAYAR,
            ]);

            $terkunci->decrement('sisa', $data['jumlah']);

            return $pesanan;
        });

        return (new PesananResource($pesanan))
            ->response()
            ->setStatusCode(201);
    }

    // Membayar pesanan.
    public function bayar(Pesanan $pesanan): JsonResponse|PesananResource
    {
        if ($pesanan->status !== Pesanan::MENUNGGU_BAYAR) {
            return response()->json([
                'message' => 'Pesanan tidak dapat dibayar karena status bukan menunggu bayar.',
            ], 409);
        }

        $pesanan->update([
            'status' => Pesanan::LUNAS,
        ]);

        return new PesananResource($pesanan);
    }

    // Membatalkan pesanan dan mengembalikan stok tiket.
    public function batal(Pesanan $pesanan): JsonResponse|PesananResource
    {
        return DB::transaction(function () use ($pesanan) {
            $pesananTerkunci = Pesanan::lockForUpdate()
                ->findOrFail($pesanan->id);

            if ($pesananTerkunci->status !== Pesanan::MENUNGGU_BAYAR) {
                return response()->json([
                    'message' => 'Pesanan tidak dapat dibatalkan karena status bukan menunggu bayar.',
                ], 409);
            }

            $pesananTerkunci->update([
                'status' => Pesanan::BATAL,
            ]);

            $konser = Konser::lockForUpdate()
                ->findOrFail($pesananTerkunci->konser_id);

            $konser->increment('sisa', $pesananTerkunci->jumlah);

            return new PesananResource($pesananTerkunci);
        });
    }
}
