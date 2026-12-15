@extends('Dashboard.layouts')

@section('pages')
<div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                @if ($count > 0)
                <div class="d-flex justify-end">
                    <form class="form-inline ml-auto" method="POST" action="/hapus-perhitungan">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-sm mb-2">Hapus Records</button>
                    </form>
                </div>
                @else
                <div class="d-flex justify-end">
                    <form class="form-inline ml-auto" method="POST" action="/perhitungan">
                        @csrf
                        <div class="form-group">

                            <input type="date" class="form-control" id="awal" name="awal" required>
                        </div>
                        <div class="form-group">

                            <input type="date" class="form-control" id="akhir" name="akhir" required>
                        </div>
                        <button type="submit" class="btn btn-primary mb-2">Submit</button>
                    </form>
                </div>
                @endif

                <h4 class="card-title">Tabel Data Perhitungan</h4>
                <br>
                <div class="table-responsive">
                    <table id="example" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Wilayah</th>
                                <th>AQI</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->wilayah }}</td>
                                <td>{{ round($item->aqi)  }}</td>
                                <td>{{ $item->latitude }}</td>
                                <td>{{ $item->longitude }}</td>
                                <td>{{ $item->keterangan }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
              </div>
            </div>
        </div>
      </div>
@endsection
