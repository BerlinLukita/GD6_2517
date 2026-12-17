<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KonserResource;
use App\Models\Konser;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class KonserController extends Controller
{
    // Menampilkan daftar konser dengan filter kota.
    public function index(Request $request): AnonymousResourceCollection
    {
        $kota = $request->query('kota');

        $daftarKonser = Konser::with('promotor')
            ->when($kota, function ($query, $kota) {
                $query->where('kota', $kota);
            })
            ->orderBy('tanggal')
            ->get();

        return KonserResource::collection($daftarKonser);
    }

    // Menampilkan detail konser.
    public function show(Konser $konser): KonserResource
    {
        return new KonserResource($konser->load('promotor'));
    }

    // Aturan validasi untuk tambah dan ubah konser.
    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'sisa' => ['required', 'integer', 'min:0'],
            'tanggal' => ['required', 'date'],
            'promotor_id' => ['required', 'exists:App\Models\Promotor,id'],
        ];
    }

    // Menambahkan konser baru.
    public function store(Request $request): KonserResource
    {
        $data = $request->validate($this->aturan());

        $konser = Konser::create($data);

        return new KonserResource($konser->load('promotor'));
    }

    // Mengubah seluruh data konser.
    public function update(Request $request, Konser $konser): KonserResource
    {
        $data = $request->validate($this->aturan());

        $konser->update($data);

        return new KonserResource($konser->load('promotor'));
    }

    // Menghapus konser jika belum memiliki pesanan.
    public function destroy(Konser $konser): Response|\Illuminate\Http\JsonResponse
    {
        if ($konser->pesanans()->exists()) {
            return response()->json([
                'message' => 'Konser tidak dapat dihapus karena sudah memiliki pesanan.',
            ], 409);
        }

        $konser->delete();

        return response()->noContent();
    }
}
