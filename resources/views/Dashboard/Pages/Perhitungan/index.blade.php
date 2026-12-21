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
                                    <button type="button"
                                            class="btn btn-outline-info btn-sm btn-nb-detail"
                                            data-wilayah="{{ $item->wilayah }}"
                                            data-aqi="{{ round($item->aqi) }}"
                                            data-class="{{ $item->nb_class }}"
                                            data-probability="{{ $item->nb_probability !== null ? number_format((float) $item->nb_probability, 4, '.', '') : '' }}"
                                            data-detail="{{ json_encode($item->nb_detail) }}">
                                        <i class="mdi mdi-eye"></i> Detail
                                    </button>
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

    <div class="modal fade" id="nbDetailModal" tabindex="-1" role="dialog" aria-labelledby="nbDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nbDetailModalLabel">Detail Perhitungan Naive Bayes</h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <h6 class="mb-1" id="nb-detail-wilayah"></h6>
                        <small class="text-muted">X (rata-rata median): <span id="nb-detail-x"></span></small>
                        <div class="mt-2">
                            <span class="badge badge-info p-2" id="nb-detail-class"></span>
                            <span class="badge badge-success p-2" id="nb-detail-prob"></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Kelas</th>
                                    <th>Keterangan</th>
                                    <th>Prior</th>
                                    <th>Mean</th>
                                    <th>Std. Dev</th>
                                    <th>Gaussian</th>
                                    <th>Posterior</th>
                                </tr>
                            </thead>
                            <tbody id="nb-detail-body"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const modalElement = document.getElementById('nbDetailModal');
        if (!modalElement) return;

        function numberText(value, digits) {
          if (value === null || value === undefined || value === '') return '-';
          return Number(value).toFixed(digits);
        }

        function percentText(value, digits) {
          if (value === null || value === undefined || value === '') return '-';
          return (Number(value) * 100).toFixed(digits) + '%';
        }

        function addCell(row, text, className) {
          const cell = document.createElement('td');
          cell.textContent = text;
          if (className) cell.className = className;
          row.appendChild(cell);
        }

        let modalInstance = null;

        function showDetailModal() {
          if (window.bootstrap && bootstrap.Modal) {
            if (!modalInstance) {
              modalInstance = new bootstrap.Modal(modalElement);
            }
            modalInstance.show();
            return;
          }

          if (window.jQuery && $.fn.modal) {
            $(modalElement).modal('show');
          }
        }

        document.addEventListener('click', function (event) {
          if (!event.target.closest('[data-dismiss="modal"], [data-bs-dismiss="modal"]')) {
            return;
          }

          if (modalInstance) {
            modalInstance.hide();
          } else if (window.jQuery && $.fn.modal) {
            $(modalElement).modal('hide');
          }
        });

        document.addEventListener('click', function (event) {
          const button = event.target.closest('.btn-nb-detail');
          if (!button) return;

          let detail;

          try {
            detail = JSON.parse(button.dataset.detail || '[]');
          } catch (error) {
            console.error('Detail Naive Bayes tidak valid:', error);
            return;
          }

          const predictedClass = button.dataset.class || '';

          document.getElementById('nb-detail-wilayah').textContent = button.dataset.wilayah || '';
          document.getElementById('nb-detail-x').textContent = button.dataset.aqi || '-';
          document.getElementById('nb-detail-class').textContent = predictedClass || '-';
          document.getElementById('nb-detail-prob').textContent = button.dataset.probability
            ? 'Probabilitas ' + button.dataset.probability + '%'
            : '-';

          const body = document.getElementById('nb-detail-body');
          body.innerHTML = '';

          detail.forEach(function (item) {
            const row = document.createElement('tr');
            if (item.class === predictedClass) {
              row.className = 'table-success';
            }

            addCell(row, item.class || '-');
            addCell(row, item.keterangan || '-');
            addCell(row, percentText(item.prior, 2));
            addCell(row, numberText(item.mean, 4));
            addCell(row, numberText(item.stddev, 4));
            addCell(row, item.gaussian !== null && item.gaussian !== undefined ? Number(item.gaussian).toExponential(6) : '-');
            addCell(row, numberText(item.posterior_percent, 4) + '%');
            body.appendChild(row);
          });

          showDetailModal();
        });
      });
    </script>
@endsection