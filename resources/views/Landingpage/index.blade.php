<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIS NAIVE BAYES</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <style>
    html, body {
        height: 100%;
    }
    body {
        display: flex;
        flex-direction: column;
    }
    #content {
        flex: 1;
    }
    #map {
        height: 400px;
    }
    .hero {
        background: #f8f9fa;
        padding: 50px 0;
    }
    .footer {
        background: #343a40;
        color: white;
        padding: 20px 0;
    }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <a class="navbar-brand" href="#">GIS NAIVE BAYES</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link login-admin" href="{{ Auth::user() ? '/home' : '/login' }}">{{ Auth::user() ? 'Dashboard' : 'Login Admin'}}</a>
                </li>
            </ul>
        </div>
    </nav>

    <div id="content">
        <section class="hero text-center">
            <div class="container">
                <h1>Pemetaan Wilayah Kalimantan</h1>
                <p class="lead">Pengukuran kualitas udara dengan metode naive bayes.</p>
            </div>
        </section>

        <div id="map" class="container my-5"></div>

        <section class="content">
            <div class="container">
                <p class="lead">Air Quality Index</p>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Good</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">0 - 50</h3>
                            <div style="width: 25px; height: 25px; background-color: green;"></div>
                        </div>
                        <p>Kualitas udara dianggap memuaskan dan menimbulkan risiko kesehatan yang sangat sedikit atau tidak ada sama sekali.</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Moderate</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">51 - 100</h3>
                            <div style="width: 25px; height: 25px; background-color: #ffde33;"></div>
                        </div>
                        <p>Kualitas udara dapat diterima; namun, bagi beberapa orang yang sangat sensitif terhadap polusi udara, mungkin ada risiko kesehatan moderat.</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Unhealty for sensitive group</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">101 - 150</h3>
                            <div style="width: 25px; height: 25px; background-color: #ff9933;"></div>
                        </div>
                        <p>Anggota kelompok sensitif mungkin mengalami efek kesehatan. Masyarakat umum tidak mungkin terpengaruh.</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Unhealty</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">151 - 200</h3>
                            <div style="width: 25px; height: 25px; background-color: #cc0033;"></div>
                        </div>
                        <p>Setiap orang mungkin mulai mengalami efek kesehatan; anggota kelompok sensitif mungkin mengalami efek kesehatan yang lebih serius.</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Vary Unhealty</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">201 - 300</h3>
                            <div style="width: 25px; height: 25px; background-color: #660099;"></div>
                        </div>
                        <p>Peringatan kesehatan kondisi darurat. Seluruh populasi lebih mungkin terkena dampak.</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Hazardous</strong>
                        <div class="d-flex align-items-center">
                            <h3 class="mb-0 mr-2">301 - 500</h3>
                            <div style="width: 25px; height: 25px; background-color: #7e0023;"></div>
                        </div>
                        <p>Kualitas udara sangat buruk yang akan memicu peringatan kesehatan kondisi darurat. Semua orang lebih mungkin terkena dampak serius.</p>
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
            </div>
        </section>
    </div>

    <footer class="footer text-center">
        <div class="container">
            <p>&copy; 2024 GIS Naive Bayes. All rights reserved.</p>
        </div>
    </footer>
    <script src={{ asset('js/jquery-3.7.1.js') }}></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src={{ asset('js/main-map.js') }}></script>
</body>
</html>
