@extends('Dashboard.layouts')

@section('pages')
<div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                  <h4 class="card-title">Tambah Data Aktual</h4>
                  <div class="alert alert-warning" role="alert">
                      Pastikan menunggu hasil dari latitude dan longtitude
                  </div>
                <form class="forms-sample" method="POST" action="/tambah-aktual">
                    @csrf
                    <div class="form-group mt-4">
                        <label for="wilayah">Nama Wilayah</label>
                        <input name="wilayah" type="text" class="form-control" id="wilayah" placeholder="Inputkan Nama Wilayah" required>
                    </div>
                    <div class="form-group">
                        <label for="date">Tanggal</label>
                        <input name="tanggal" type="date" class="form-control" id="date" required>
                    </div>
                    <div class="form-group">
                        <label for="min">Min</label>
                        <input name="min" step="any" type="number" class="form-control" id="min" placeholder="Nilai Minimal" required>
                    </div>
                    <div class="form-group">
                        <label for="max">Max</label>
                        <input name="max" step="any" type="number" class="form-control" id="max" placeholder="Nilai Maximal" required>
                    </div>
                    <div class="form-group">
                        <label for="median">Median</label>
                        <input name="median" step="any" type="number" class="form-control" id="median" placeholder="Nilai Median" required>
                    </div>
                    <div class="form-group">
                        <label for="median">Tipe</label>
                        <select class="form-control" name="tipe">
                            <option value="PM10">PM10</option>
                            <option value="PM2.5">PM2.5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="latitude">Latitude</label>
                        <input name="latitude" step="any" type="number" class="form-control" id="latitude" placeholder="Latitude" required readonly>
                    </div>
                    <div class="form-group">
                        <label for="longitude">Longitude</label>
                        <input name="longitude" step="any" type="number" class="form-control" id="longitude" placeholder="Longitude" required readonly>
                        <small id="geocode-status" class="form-text text-muted">Ketik nama kota di Kalimantan (contoh: Balikpapan).</small>
                    </div>
                    {{-- <input type="text" name="latitude" id="latitude">
                    <input type="text" name="longitude" id="longitude"> --}}
                    <button type="submit" class="btn btn-primary mr-2">Submit</button>
                </form>
              </div>
            </div>
        </div>
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Tabel Data Aktual</h4>
                <br>
                <div class="table-responsive">
                    <table id="example" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Wilayah</th>
                                <th>Min</th>
                                <th>Max</th>
                                <th>Median</th>
                                <th>Tipe</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->wilayah }}</td>
                                <td>{{ $item->min }}</td>
                                <td>{{ $item->max }}</td>
                                <td>{{ $item->median }}</td>
                                <td>{{ $item->tipe }}</td>
                                <td>{{ $item->latitude }}</td>
                                <td>{{ $item->longitude }}</td>
                                <td>{{ $item->tanggal }}</td>
                                <td>
                                    <form id="hapusForm{{$item->id}}" action="/hapus-altual/{{$item->id}}" method="POST">
                                        @csrf
                                        @method('delete')
                                        <button type="button" class="btn btn-danger btn-sm" onclick="konfirmasiHapus({{$item->id}})">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
              </div>
            </div>
        </div>
      </div>
      <script>
        function konfirmasiHapus(id) {
            if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                document.getElementById('hapusForm'+id).submit();
            }
        }
    </script>
@endsection
