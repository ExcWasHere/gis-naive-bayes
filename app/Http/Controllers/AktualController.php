<?php

namespace App\Http\Controllers;

use App\Imports\AktualImport;
use App\Models\Aktual;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AktualController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Aktual::orderBy('created_at', 'desc')->get();


        return view('Dashboard.Pages.Data-aktual.index', compact('data'));
    }

    public function indexImport()
    {
        $data = Aktual::orderBy('created_at', 'desc')->get();

        return view('Dashboard.Pages.Import.index', compact('data'));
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
        $bounds = config('kalimantan.bounds');

        $request->validate([
            'wilayah' => 'required|string',
            'tanggal' => 'required|date',
            'min' => 'required|numeric',
            'max' => 'required|numeric',
            'median' => 'required|numeric',
            'tipe' => 'required|string',
            'latitude' => 'required|numeric|between:'.$bounds['min_lat'].','.$bounds['max_lat'],
            'longitude' => 'required|numeric|between:'.$bounds['min_lng'].','.$bounds['max_lng'],
        ]);

        Aktual::create([
            'wilayah' => $request->input('wilayah'),
            'tanggal' => $request->input('tanggal'),
            'min' => $request->input('min'),
            'max' => $request->input('max'),
            'median' => $request->input('median'),
            'tipe' => $request->input('tipe'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
        ]);

        return back();
    }

    public function excelImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $file = $request->file('file');

        Excel::import(new AktualImport, $file);

        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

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
        Aktual::findOrFail($id)->delete();

        return back();
    }
}
