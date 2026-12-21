<?php

namespace App\Http\Controllers;

use App\Models\Aktual;
use App\Models\Perhitungan;
use App\Services\NaiveBayesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerhitunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(NaiveBayesService $naiveBayes)
    {
        $data = Perhitungan::orderBy('aqi')->get();

        $count = $data->count();

        $period = Perhitungan::query()
            ->whereNotNull('tanggal_awal')
            ->whereNotNull('tanggal_akhir')
            ->latest('id')
            ->first(['tanggal_awal', 'tanggal_akhir']);

        $profile = $period
            ? $naiveBayes->profileForRange(
                $period->tanggal_awal->toDateString(),
                $period->tanggal_akhir->toDateString()
            )
            : null;

        return view('Dashboard.Pages.Perhitungan.index', compact('data', 'count', 'period', 'profile'));
    }


    public function getPerhitungan() {
        $data = Perhitungan::orderBy('aqi')->get();

        return response()->json($data);
    }


    public function getMapData(Request $request, NaiveBayesService $naiveBayes)
    {
        $bounds = config('kalimantan.bounds');
        $tanggalAwal = $request->query('awal');
        $tanggalAkhir = $request->query('akhir');
        $wilayah = $request->query('wilayah');

        if ($tanggalAwal && $tanggalAkhir) {
            $calculation = $naiveBayes->calculate($tanggalAwal, $tanggalAkhir, $wilayah ?: null);
            $rows = collect($calculation['results'])->map(fn (array $row) => (object) $row);
        } else {
            $query = Perhitungan::query()
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereBetween('latitude', [$bounds['min_lat'], $bounds['max_lat']])
                ->whereBetween('longitude', [$bounds['min_lng'], $bounds['max_lng']]);

            if ($wilayah) {
                $query->where('wilayah', $wilayah);
            }

            $rows = $query->get();
        }

        // Inisialisasi array untuk menyimpan informasi marker
        $markers = [];

        // Iterasi melalui setiap entri perhitungan
        foreach ($rows as $data) {
            // Buat informasi popup untuk marker
            $popupContent = "<b>" . $data->wilayah . "</b><br>";
            $popupContent .= "Detail Informasi <br>";
            $popupContent .= "AQI: " . round($data->aqi);
            // Tambahkan kotak berwarna hijau setelah teks "AQI"
            if ($data->aqi > 0 && $data->aqi <= 50) {
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: green; margin-left: 5px;'></div> <br>";
            } else if ($data->aqi > 50 && $data->aqi <= 100){
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: #ffde33; margin-left: 5px;'></div> <br>";
            } else if ($data->aqi > 100 && $data->aqi <= 150){
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: #ff9933; margin-left: 5px;'></div> <br>";
            }else if ($data->aqi > 150 && $data->aqi <= 200){
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: #cc0033; margin-left: 5px;'></div> <br>";
            }else if ($data->aqi > 200 && $data->aqi <= 300){
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: #660099; margin-left: 5px;'></div> <br>";
            }else if ($data->aqi > 300 && $data->aqi <= 500){
                $popupContent .= "<div style='display: inline-block; width: 12px; height: 12px; background-color: #7e0023; margin-left: 5px;'></div> <br>";
            }

            if (! empty($data->nb_class)) {
                $popupContent .= "Kelas Naive Bayes: " . $data->nb_class;
                if (isset($data->nb_probability)) {
                    $popupContent .= " (" . number_format((float) $data->nb_probability, 2) . "%)";
                }
                $popupContent .= "<br>";
            }

            $popupContent .= "Keterangan : " . $data->keterangan;

            // Tambahkan marker ke array
            $markers[] = [
                'latitude' => $data->latitude,
                'longitude' => $data->longitude,
                'aqi' => $data->aqi,
                'nb_class' => $data->nb_class ?? null,
                'nb_probability' => $data->nb_probability ?? null,
                'popupContent' => $popupContent,
            ];
        }

        // Kirim data marker sebagai respons JSON
        return response()->json($markers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, NaiveBayesService $naiveBayes)
    {
        $validated = $request->validate([
            'awal' => 'required|date',
            'akhir' => 'required|date|after_or_equal:awal',
        ]);

        $calculation = $naiveBayes->calculate($validated['awal'], $validated['akhir']);

        if (empty($calculation['results'])) {
            return back()->with('error', 'Tidak ada data aktual valid pada rentang tanggal tersebut.');
        }

        DB::transaction(function () use ($calculation, $validated) {
            Perhitungan::query()->delete();

            foreach ($calculation['results'] as $result) {
                Perhitungan::create([
                    'wilayah' => $result['wilayah'],
                    'tanggal_awal' => $validated['awal'],
                    'tanggal_akhir' => $validated['akhir'],
                    'aqi' => $result['aqi'],
                    'latitude' => $result['latitude'],
                    'longitude' => $result['longitude'],
                    'keterangan' => $result['keterangan'],
                    'nb_class' => $result['nb_class'],
                    'nb_probability' => $result['nb_probability'],
                    'jumlah_data' => $result['jumlah_data'],
                    'nb_detail' => $result['detail'],
                ]);
            }
        });

        return back()->with('status', 'Perhitungan Naive Bayes berhasil dihitung untuk '.count($calculation['results']).' wilayah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        Perhitungan::truncate();

        return back()->with('status', 'Semua hasil perhitungan berhasil dihapus.');
    }
}