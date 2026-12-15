<?php

namespace App\Http\Controllers;

use App\Models\Aktual;
use App\Models\Perhitungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerhitunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Perhitungan::all();

        $count = Perhitungan::count();

        return view('Dashboard.Pages.Perhitungan.index', compact('data', 'count'));
    }


    public function getPerhitungan() {
        $data = Perhitungan::orderBy('aqi')->get();

        return response()->json($data);
    }


    public function getMapData(){
        $bounds = config('kalimantan.bounds');

        $perhitungan = Perhitungan::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [$bounds['min_lat'], $bounds['max_lat']])
            ->whereBetween('longitude', [$bounds['min_lng'], $bounds['max_lng']])
            ->get();

        // Inisialisasi array untuk menyimpan informasi marker
        $markers = [];

        // Iterasi melalui setiap entri perhitungan
        foreach ($perhitungan as $data) {
            // Buat informasi popup untuk marker
            $popupContent = "<b>" . $data->wilayah . "</b><br>";
            $popupContent .= "Detail Informasi <br>";
            $popupContent .= "AQI: " . round($data->aqi) ;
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
            $popupContent .= "Keterangan : " . $data->keterangan;

            // Tambahkan marker ke array
            $markers[] = [
                'latitude' => $data->latitude,
                'longitude' => $data->longitude,
                'aqi' => $data->aqi,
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
    public function store(Request $request)
    {

        $tanggalAwal = $request->input('awal');

        $tanggalAkhir = $request->input('akhir');

        $bounds = config('kalimantan.bounds');

        $aktual = Aktual::whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->whereBetween('latitude', [$bounds['min_lat'], $bounds['max_lat']])
        ->whereBetween('longitude', [$bounds['min_lng'], $bounds['max_lng']])
        ->select('wilayah', DB::raw('AVG(median) as average_median'), 'latitude', 'longitude')
        ->groupBy('wilayah', 'latitude', 'longitude')
        ->get();


        foreach ($aktual as $item) {
            // Simpan data ke dalam tabel perhitungan
            if ($item->average_median <= 50) {
                $keterangan = 'Bersih';
            } elseif ($item->average_median <= 100) {
                $keterangan = 'Sedang';
            } elseif ($item->average_median <= 150) {
                $keterangan = 'Tidak Sehat';
            } elseif ($item->average_median <= 200) {
                $keterangan = 'Sangat Tidak Sehat';
            } else {
                $keterangan = 'Berbahaya';
            }


            Perhitungan::create([
                'wilayah' => $item->wilayah,
                'aqi' => $item->average_median, // Menggunakan median sebagai nilai AQI
                'latitude' => $item->latitude,
                'longitude' => $item->longitude,
                'keterangan' => $keterangan,
            ]);
        }

        return back();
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

        return back();
    }
}
