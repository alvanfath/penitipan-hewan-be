<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Hewan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function getListTransaksi(Request $request)
    {
        try {
            if ($request->has('id') && !empty($request->input('id'))) {
                $data = Transaksi::where(
                    'id',
                    $request->input('id')
                )->firstOrFail();

                $data['biaya_sementara'] = $data->hitungBiayaTambahan();
                $response = [
                    'status' => 200,
                    'message' => 'sukses',
                    'data' => $data,
                ];
                return response()->json($response);
            } else {
                $page = $request->input('page', 1);
                $pageSize = $request->input('pageSize', 10);
                $query = Transaksi::query()
                    ->orderByRaw("CASE WHEN status = 'Ongoing' THEN 0 ELSE 1 END")
                    ->orderBy('created_at', 'desc');
                $jenisHewan = $request->query('jenisHewan');
                $ids = is_array($jenisHewan) ? $jenisHewan : [$jenisHewan];
                if ($request->has('jenisHewan') && !empty($jenisHewan)) {
                    $query->whereIn('id_hewan', $ids);
                }
                $listTransaksi = $query->paginate($pageSize, ['*'], 'page', $page);
                $listTransaksi->getCollection()->transform(function ($item) {
                    $item['biaya_sementara'] = $item->hitungBiayaTambahan();
                    return $item;
                });
                $response = [
                    "status" => 200,
                    "message" => "sukses",
                    "data" => [
                        "responseData" => $listTransaksi->items(),
                        "total" => $listTransaksi->total(),
                        "page" => $listTransaksi->currentPage(),
                        "pageSize" => $listTransaksi->perPage(),
                    ]
                ];
            }
            return response()->json($response, 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 400,
                'message' => $th->getMessage(),
                'data' => null,
            ], 400);
        }
    }


    public function createTransaksi(Request $request)
    {
        try {
            $rules = [
                'id_hewan' => 'required|exists:hewan,id',
                'nama_hewan' => 'required|string|max:255',
                'nama_pemilik' => 'required|string|max:255',
                'no_telp' => 'required|string|max:20',
                'email' => 'required|email|max:255',
                'waktu_penitipan' => 'required|string',
                'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048', // <= validasi foto
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Validasi gagal',
                    'data' => $validator->errors(),
                ], 422);
            }

            $data = $validator->validated();

            // convert tanggal string ke Carbon
            try {
                $data['waktu_penitipan'] = Carbon::parse($data['waktu_penitipan']);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Format waktu_penitipan tidak valid. Gunakan format dd-mm-YYYY HH:ii',
                    'data' => null,
                ], 422);
            }

            // generate kode_penitipan
            $nextId = (Transaksi::max('id') ?? 0) + 1;
            $tanggal = Carbon::now()->format('ymd');
            $jenis = Hewan::where('id', $data['id_hewan'])->firstOrFail();
            $jenisHewan = $jenis->jenis_hewan;
            $kode = "{$tanggal}/{$jenisHewan}/{$nextId}";
            $data['kode_penitipan'] = $kode;

            if ($request->hasFile('foto')) {
                // simpan dan dapatkan path relatif: transaksi/namafile.jpg
                $path = $request->file('foto')->store('transaksi', 'public');
                $data['foto'] = $path;
            }

            $transaksi = Transaksi::create($data);

            if ($transaksi->foto) {
                $transaksi->foto_url = url('storage/' . $transaksi->foto);
            }

            return response()->json([
                'status' => 201,
                'message' => 'Transaksi berhasil dibuat',
                'data' => $transaksi,
            ], 201);

        } catch (\Throwable $th) {
            return response()->json([
                'status' => 400,
                'message' => $th->getMessage(),
                'data' => null,
            ], 400);
        }
    }


    public function pengambilanHewan(Request $request)
    {
        try {
            $rules = [
                'tunai' => 'required|numeric',
                'id' => 'required|exists:transaksi,id',
                'waktu_pengambilan' => 'required|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Validasi gagal',
                    'data' => $validator->errors(),
                ], 422);
            }
            $data = $validator->validated();
            try {
                $data['waktu_pengambilan'] = Carbon::createFromFormat('d-m-Y H:i', $data['waktu_pengambilan']);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Format waktu_penitipan tidak valid. Gunakan format dd-mm-YYYY HH:ii',
                    'data' => null,
                ], 422);
            }
            $dataTransaksi = Transaksi::where('id', $data['id'])->firstOrFail();
            if ($dataTransaksi->status != 'Ongoing') {
                return response()->json([
                    'status' => 400,
                    'message' => 'data ini sudah diproses',
                    'data' => null,
                ], 400);
            }
            $kembali = $data['tunai'] - $dataTransaksi->hitungBiayaTambahan();
            if ($data['waktu_pengambilan'] > $dataTransaksi->waktu_penitipan) {
                $dataTransaksi->update([
                    'waktu_pengambilan' => $data['waktu_pengambilan'],
                    'biaya' => $dataTransaksi->hitungBiayaTambahan(),
                    'tunai' => $data['tunai'],
                    'kembali' => $kembali,
                    'status' => 'Done',
                ]);
                return response()->json([
                    'status' => 200,
                    'message' => 'Sukses',
                    'data' => $dataTransaksi,
                ], 200);
            } else {
                return response()->json([
                    'status' => 422,
                    'message' => 'Validasi gagal',
                    'data' => 'Waktu pengambilan tidak sesuai',
                ], 422);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 400,
                'message' => $th->getMessage(),
                'data' => null,
            ], 400);
        }
    }


}
