@extends('Dashboard.layouts')

@section('pages')
<div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
              <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
                    <div>
                        <h4 class="card-title mb-1">Perhitungan Naive Bayes</h4>
                        <p class="text-muted mb-0">Atribut yang dihitung: <strong>median</strong>. Data PM10 dan PM2.5 digabung.</p>
                    </div>
                    @if ($count > 0)
                    <form class="form-inline" method="POST" action="/hapus-perhitungan">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus Records</button>
                    </form>
                    @endif
                </div>

                <form class="form-inline mb-4" method="POST" action="/perhitungan">
                    @csrf
                    <div class="form-group mr-2">
                        <label for="awal" class="mr-2">Awal</label>
                        <input type="date" class="form-control" id="awal" name="awal" value="{{ old('awal', $period?->tanggal_awal?->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group mr-2">
                        <label for="akhir" class="mr-2">Akhir</label>
                        <input type="date" class="form-control" id="akhir" name="akhir" value="{{ old('akhir', $period?->tanggal_akhir?->format('Y-m-d')) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Hitung Naive Bayes</button>
                </form>

                @if ($profile && $profile['total_data'] > 0)
                <h5 class="card-title">Ringkasan Perhitungan Naive Bayes</h5>
                <p class="text-muted">Total data median: <strong>{{ $profile['total_data'] }}</strong>. X setiap wilayah = rata-rata median wilayah pada rentang tanggal.</p>
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Keterangan</th>
                                <th>Jumlah Data</th>
                                <th>Prior P(C)</th>
                                <th>Mean (&mu;)</th>
                                <th>Std. Dev (&sigma;)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($profile['classes'] as $class)
                            <tr>
                                <td>{{ $class['class'] }}</td>
                                <td>{{ $class['keterangan'] }}</td>
                                <td>{{ $class['count'] }}</td>
                                <td>{{ number_format($class['prior'], 6) }} ({{ number_format($class['prior'] * 100, 2) }}%)</td>
                                <td>{{ $class['mean'] !== null ? number_format($class['mean'], 4) : '-' }}</td>
                                <td>{{ $class['stddev'] !== null ? number_format($class['stddev'], 4) : '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small">
                    Rumus: P(C) = jumlah data kelas / total data; &mu; dan &sigma; dihitung dari median tiap kelas (population standard deviation);
                    P(x|C) = 1/(&sigma;&radic;(2&pi;)) &times; e<sup>-((x-&mu;)<sup>2</sup>/(2&sigma;<sup>2</sup>))</sup>;
                    Posterior = (P(x|C) &times; P(C)) / &Sigma;(P(x|C) &times; P(C)).
                </p>
                @elseif ($count > 0)
                <div class="alert alert-warning" role="alert">
                    Hasil perhitungan lama belum menyimpan detail Naive Bayes. Klik <strong>Hitung Naive Bayes</strong> untuk menghitung ulang.
                </div>
                @endif

                <h4 class="card-title">Tabel Hasil Perhitungan</h4>
                <br>
                <div class="table-responsive">
                    <table id="example" class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Wilayah</th>
                                <th>AQI</th>
                                <th>Kelas Naive Bayes</th>
                                <th>Keterangan</th>
                                <th>Probabilitas</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->wilayah }}</td>
                                <td>{{ round($item->aqi) }}</td>
                                <td>{{ $item->nb_class ?? '-' }}</td>
                                <td>{{ $item->keterangan }}</td>
                                <td>{{ $item->nb_probability !== null ? number_format((float) $item->nb_probability, 2).'%' : '-' }}</td>
                                <td>{{ $item->latitude }}</td>
                                <td>{{ $item->longitude }}</td>
                                <td>
                                    @if ($item->nb_detail)
                                    <details>
                                        <summary>Lihat</summary>
                                        <table class="table table-sm table-bordered mt-2 mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Kelas</th>
                                                    <th>Gaussian</th>
                                                    <th>Posterior</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($item->nb_detail as $detail)
                                                <tr>
                                                    <td>{{ $detail['class'] }}</td>
                                                    <td>{{ number_format((float) $detail['gaussian'], 8) }}</td>
                                                    <td>{{ number_format((float) $detail['posterior_percent'], 4) }}%</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </details>
                                    @else
                                    -
                                    @endif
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
@endsection