@extends('Dashboard.layouts')

@section('pages')
<div class="main-panel">
    <div class="content-wrapper">
      <div class="row">
        <div class="col-12 col-xl-12 grid-margin stretch-card">
            <div class="row w-100 flex-grow">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <p class="card-title">Map Wilayah Kalimantan</p>
                    {{-- The MAP --}}
                    <div id="map"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <div class="col-12 col-xl-12 grid-margin stretch-card">
          <div class="row w-100 flex-grow">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <p class="card-title">Chart Perankingan AQI</p>
                  <div class="row mb-3">
                  </div>
                  <canvas id="audience-chart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-6 grid-margin stretch-card">
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body">
              <h4 class="card-title">Tabel Perankingan Wilayah</h4>
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>
                        No
                      </th>
                      <th>
                        Wilayah
                      </th>
                      <th>
                        AQI
                      </th>
                      <th>
                        Keterangan
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($data as $item)
                    <tr>
                      <td class="py-1">
                        {{ $loop->iteration }}
                      </td>
                      <td>
                        {{ $item->wilayah }}
                      </td>
                      <td>
                        {{ round($item->aqi)  }}
                      </td>
                      <td>
                        {{ $item->keterangan }}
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
      <!-- row end -->
      {{-- <div class="row">
      </div> --}}
      <!-- row end -->
    </div>
@endsection
