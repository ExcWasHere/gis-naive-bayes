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
    .wilayah-options {
        position: absolute;
        z-index: 1050;
        left: 0;
        right: 0;
        top: 100%;
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        max-height: 240px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
    }
    .wilayah-options.show {
        display: block;
    }
    .wilayah-option {
        display: block;
        width: 100%;
        padding: .45rem .75rem;
        border: 0;
        background: transparent;
        text-align: left;
        font-size: .9rem;
    }
    .wilayah-option:hover,
    .wilayah-option.active {
        background: #eef6ff;
    }
    .wilayah-empty {
        padding: .45rem .75rem;
        color: #6c757d;
        font-size: .9rem;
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

        <section class="container mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Filter Periode dan Wilayah</h5>
                    @if ($error)
                        <div class="alert alert-danger" role="alert">{{ $error }}</div>
                    @endif
                    <form method="GET" action="/" class="form-row align-items-end">
                        <div class="form-group col-md-3">
                            <label for="awal">Tanggal Awal</label>
                            <input type="date" class="form-control" id="awal" name="awal" value="{{ $awal }}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="akhir">Tanggal Akhir</label>
                            <input type="date" class="form-control" id="akhir" name="akhir" value="{{ $akhir }}" required>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="wilayah-search">Wilayah (opsional)</label>
                            <div class="position-relative wilayah-combobox">
                                <input type="text"
                                       class="form-control"
                                       id="wilayah-search"
                                       value="{{ $wilayah }}"
                                       placeholder="Semua Wilayah"
                                       autocomplete="off"
                                       role="combobox"
                                       aria-expanded="false"
                                       aria-controls="wilayah-options">
                                <input type="hidden" name="wilayah" id="wilayah" value="{{ $wilayah }}">
                                <div class="wilayah-options" id="wilayah-options" role="listbox">
                                    <button type="button" class="wilayah-option {{ ! $wilayah ? 'active' : '' }}" data-value="">Semua Wilayah</button>
                                    @foreach ($wilayahOptions as $option)
                                        <button type="button" class="wilayah-option {{ $wilayah === $option ? 'active' : '' }}" data-value="{{ $option }}">{{ $option }}</button>
                                    @endforeach
                                    <div class="wilayah-empty" id="wilayah-empty" style="display: none;">Wilayah tidak ditemukan</div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <button type="submit" class="btn btn-primary btn-block">Lihat Polusi</button>
                        </div>
                    </form>
                    @if ($period)
                        <p class="text-muted mb-0">
                            Menampilkan periode <strong>{{ $period->tanggal_awal }}</strong> s/d <strong>{{ $period->tanggal_akhir }}</strong>
                            @if ($wilayah) untuk wilayah <strong>{{ $wilayah }}</strong> @endif.
                        </p>
                    @endif
                </div>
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
                          <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 landing-pagination"></div>
                          <div class="table-responsive">
                            <table id="landing-ranking-table" class="table table-striped">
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
                                    Kelas Naive Bayes
                                  </th>
                                  <th>
                                    Keterangan
                                  </th>
                                  <th>
                                    Probabilitas
                                  </th>
                                </tr>
                              </thead>
                              <tbody>
                                @forelse ($data as $item)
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
                                    {{ $item->nb_class ?? '-' }}
                                  </td>
                                  <td>
                                    {{ $item->keterangan }}
                                  </td>
                                  <td>
                                    {{ $item->nb_probability !== null ? number_format((float) $item->nb_probability, 2).'%' : '-' }}
                                  </td>
                                </tr>
                                @empty
                                <tr>
                                  <td colspan="6" class="text-center text-muted">Tidak ada data untuk filter yang dipilih.</td>
                                </tr>
                                @endforelse
                              </tbody>
                            </table>
                          </div>
                          <div class="d-flex flex-wrap justify-content-between align-items-center mt-2 landing-pagination"></div>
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
    <script>window.mapDataUrl = @json($mapUrl);</script>
    <script src="{{ asset('js/main-map.js') }}?v={{ filemtime(public_path('js/main-map.js')) }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const search = document.getElementById('wilayah-search');
        const hidden = document.getElementById('wilayah');
        const combo = document.querySelector('.wilayah-combobox');
        const menu = document.getElementById('wilayah-options');
        const empty = document.getElementById('wilayah-empty');

        if (!search || !hidden || !combo || !menu) return;

        const options = Array.from(menu.querySelectorAll('.wilayah-option'));
        const placeholder = 'Semua Wilayah';
        let selectedText = hidden.value || placeholder;

        function showMenu() {
          menu.classList.add('show');
          search.setAttribute('aria-expanded', 'true');
        }

        function hideMenu() {
          menu.classList.remove('show');
          search.setAttribute('aria-expanded', 'false');
        }

        function markActive(value) {
          options.forEach(function (option) {
            option.classList.toggle('active', option.dataset.value === value);
          });
        }

        function selectOption(option) {
          hidden.value = option.dataset.value || '';
          search.value = hidden.value ? option.textContent : '';
          selectedText = hidden.value ? option.textContent : placeholder;
          markActive(hidden.value);
          hideMenu();
        }

        function filterOptions(term) {
          let visible = 0;

          options.forEach(function (option) {
            const match = !term || option.textContent.toLowerCase().includes(term);
            option.style.display = match ? 'block' : 'none';
            if (match) visible++;
          });

          if (empty) empty.style.display = visible ? 'none' : 'block';
        }

        search.addEventListener('focus', function () {
          search.select();
          filterOptions('');
          showMenu();
        });

        search.addEventListener('click', function (event) {
          event.stopPropagation();
          filterOptions(search.value === selectedText ? '' : search.value.toLowerCase().trim());
          showMenu();
        });

        search.addEventListener('input', function () {
          hidden.value = '';
          markActive('');
          filterOptions(this.value.toLowerCase().trim());
          showMenu();
        });

        options.forEach(function (option) {
          option.addEventListener('mousedown', function (event) {
            event.preventDefault();
            selectOption(option);
          });
        });

        search.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') {
            hideMenu();
            search.blur();
          }
        });

        search.addEventListener('blur', function () {
          window.setTimeout(function () {
            if (combo.contains(document.activeElement)) return;
            search.value = hidden.value ? selectedText : '';
            hideMenu();
          }, 120);
        });

        document.addEventListener('click', function (event) {
          if (!combo.contains(event.target)) {
            search.value = hidden.value ? selectedText : '';
            hideMenu();
          }
        });
      });
    </script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('landing-ranking-table');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const dataRows = rows.filter(function (row) {
          return !row.querySelector('td[colspan]');
        });
        const emptyRow = rows.find(function (row) {
          return row.querySelector('td[colspan]');
        }) || null;
        const perPage = 10;
        const totalPages = Math.max(1, Math.ceil(dataRows.length / perPage));
        let currentPage = 1;

        function renderPagination() {
          const start = (currentPage - 1) * perPage;
          const end = Math.min(start + perPage, dataRows.length);

          dataRows.forEach(function (row, index) {
            row.style.display = index >= start && index < end ? '' : 'none';
          });

          if (emptyRow) {
            emptyRow.style.display = dataRows.length === 0 ? '' : 'none';
          }

          document.querySelectorAll('.landing-pagination').forEach(function (container) {
            container.innerHTML = '';

            const info = document.createElement('small');
            info.className = 'text-muted';
            info.textContent = dataRows.length
              ? 'Menampilkan ' + (start + 1) + '-' + end + ' dari ' + dataRows.length + ' wilayah'
              : 'Tidak ada data';
            container.appendChild(info);

            if (totalPages <= 1) return;

            const pagination = document.createElement('ul');
            pagination.className = 'pagination pagination-sm mb-0';

            function addPageItem(label, page, disabled, active) {
              const li = document.createElement('li');
              li.className = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');

              const button = document.createElement('button');
              button.type = 'button';
              button.className = 'page-link';
              button.textContent = label;
              button.disabled = disabled;
              button.addEventListener('click', function () {
                if (disabled) return;
                currentPage = page;
                renderPagination();
              });

              li.appendChild(button);
              pagination.appendChild(li);
            }

            addPageItem('«', currentPage - 1, currentPage === 1, false);
            for (let page = 1; page <= totalPages; page++) {
              addPageItem(String(page), page, false, page === currentPage);
            }
            addPageItem('»', currentPage + 1, currentPage === totalPages, false);

            container.appendChild(pagination);
          });
        }

        renderPagination();
      });
    </script>
</body>
</html>
