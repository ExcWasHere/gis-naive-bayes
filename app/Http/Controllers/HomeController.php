<?php

namespace App\Http\Controllers;

use App\Models\Aktual;
use App\Models\Perhitungan;
use App\Services\NaiveBayesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{


    public function indexLandingPage(Request $request, NaiveBayesService $naiveBayes)
    {
        $awal = $request->query('awal');
        $akhir = $request->query('akhir');
        $wilayah = $request->query('wilayah');
        $error = null;
        $profile = null;
        $period = null;

        $wilayahOptions = Aktual::query()
            ->whereNotNull('wilayah')
            ->distinct()
            ->orderBy('wilayah')
            ->pluck('wilayah');

        if ($awal || $akhir) {
            $validator = Validator::make(
                ['awal' => $awal, 'akhir' => $akhir],
                [
                    'awal' => 'required|date',
                    'akhir' => 'required|date|after_or_equal:awal',
                ]
            );

            if ($validator->fails()) {
                $error = $validator->errors()->first();
                $data = Perhitungan::orderBy('aqi')->get();
            } else {
                $calculation = $naiveBayes->calculate($awal, $akhir, $wilayah ?: null);

                $data = collect($calculation['results'])->map(fn (array $row) => (object) $row);
                $profile = $calculation['profile'];
                $period = (object) [
                    'tanggal_awal' => $awal,
                    'tanggal_akhir' => $akhir,
                ];

                if ($data->isEmpty()) {
                    $error = 'Tidak ada data aktual valid pada rentang tanggal tersebut.';
                }
            }
        } elseif ($wilayah) {
            $data = Perhitungan::where('wilayah', $wilayah)->orderBy('aqi')->get();
        } else {
            $data = Perhitungan::orderBy('aqi')->get();
        }

        $mapQuery = array_filter([
            'awal' => $awal,
            'akhir' => $akhir,
            'wilayah' => $wilayah,
        ], fn ($value) => $value !== null && $value !== '');

        $mapUrl = '/getMap'.($mapQuery ? '?'.http_build_query($mapQuery) : '');

        return view('Landingpage.index', compact(
            'data',
            'wilayahOptions',
            'awal',
            'akhir',
            'wilayah',
            'error',
            'profile',
            'period',
            'mapUrl'
        ));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data = Perhitungan::orderBy('aqi')->get();

        return view('Dashboard.Pages.Home.index', compact('data'));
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
        //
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
    public function destroy(string $id)
    {
        //
    }
}
