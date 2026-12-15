<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Spica Admin</title>
  <!-- base:css -->
  <link rel="stylesheet" href={{ asset('vendors/mdi/css/materialdesignicons.min.css')}}>
  <link rel="stylesheet" href={{ asset('vendors/css/vendor.bundle.base.css') }}>
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href={{ asset('css/style.css') }}>

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <!-- endinject -->

</head>
<body>
  <div class="container-scroller d-flex">
    <!-- partial:./partials/_sidebar.html -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar" style="z-index: 1000">
      <ul class="nav">
        <li class="nav-item sidebar-category">
          <p>Navigation</p>
          <span></span>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/home">
            <i class="mdi mdi-view-quilt menu-icon"></i>
            <span class="menu-title">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/">
              <i class="mdi mdi-home menu-icon"></i>
              <span class="menu-title">Home</span>
            </a>
          </li>
        <li class="nav-item sidebar-category">
          <p>Components</p>
          <span></span>
        </li>
        <li class="nav-item">
          <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
            <i class="mdi mdi-view-headline menu-icon"></i>
            <span class="menu-title">Data</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="ui-basic">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item"> <a class="nav-link" href="/data-aktual">Tambah Data Aktual</a></li>
              <li class="nav-item"> <a class="nav-link" href="/import-aktual">Import Data Aktual</a></li>
              <li class="nav-item"> <a class="nav-link" href="/register">Tambah Admin Baru</a></li>
            </ul>
          </div>
        </li>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/perhitungan">
            <i class="mdi mdi-chart-pie menu-icon"></i>
            <span class="menu-title">Perhitungan</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">
            <form action="/logout" method="post">
                @csrf
                <button class="btn bg-danger btn-sm menu-title">Logout</button>
            </form>
          </a>
        </li>
      </ul>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:./partials/_navbar.html -->
      <nav class="navbar col-lg-12 col-12 px-0 py-0 py-lg-4 d-flex flex-row">
        <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
          </button>
          <h4 class="font-weight-bold mb-0 d-none d-md-block mt-1">Selamat Datang, {{ Auth::user()->name }}</h4>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item">
                <h4 id="dynamic-date" class="mb-0 font-weight-bold d-none d-xl-block"></h4>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
        <div class="navbar-menu-wrapper navbar-search-wrapper d-none d-lg-flex align-items-center">
          <ul class="navbar-nav mr-lg-2">
            <li class="nav-item nav-search d-none d-lg-block">
              <div class="input-group">
                {{-- <input type="text" class="form-control" placeholder="Search Here..." aria-label="search" aria-describedby="search"> --}}
              </div>
            </li>
          </ul>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                <span class="nav-profile-name">{{ Auth::user()->name }}</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item">

                  <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-link btn-sm"> <i class="mdi mdi-logout text-primary"></i>Logout</button>
                  </form>

                </a>
              </div>
            </li>
          </ul>
        </div>
      </nav>
      <!-- partial -->
        @yield('pages')
        <!-- content-wrapper ends -->
        <!-- partial:./partials/_footer.html -->
        <footer class="footer">
          <div class="card">
            <div class="card-body">
              <div class="d-sm-flex justify-content-center justify-content-sm-between">
                <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © GIS Naive Bayes 2024</span>

              </div>
            </div>
          </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <script src={{ asset('js/real-time.js') }}></script>
  <!-- base:js -->
  <script src={{ asset('vendors/js/vendor.bundle.base.js') }}></script>
  <!-- endinject -->
  <!-- Plugin js for this page-->
  <script src={{ asset('vendors/chart.js/Chart.min.js') }}></script>
  <!-- End plugin js for this page-->
  <!-- inject:js -->
  <script src={{ asset('js/off-canvas.js') }}></script>
  <script src={{ asset('js/hoverable-collapse.js') }}></script>
  <script src={{ asset('js/template.js') }}></script>
  <!-- endinject -->
  <!-- plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- Custom js for this page-->
  <script src={{ asset('js/dashboard.js') }}></script>
  <!-- End custom js for this page-->
  <script src={{ asset('js/main-map.js') }}></script>

  <script src={{ asset('js/jquery-3.7.1.js') }}></script>

  <script src={{ asset('js/dataTables.js') }}></script>

  <script src={{ asset('js/dataTables.bootstrap5.js') }}></script>

  <script src={{ asset('js/stateRestore.bootstrap5.js') }}></script>

  <script src={{ asset('js/dataTables.stateRestore.js') }}></script>

  <script src={{ asset('js/dataTables.buttons.js') }}></script>

  <script src={{ asset('js/buttons.bootstrap5.js') }}></script>

  <script>
    // Batas wilayah Pulau Kalimantan, Indonesia
    const KALIMANTAN_BOUNDS = { minLat: -4.5, maxLat: 4.5, minLng: 108.3, maxLng: 119.5 };

    function isInKalimantan(lat, lng) {
        return lat >= KALIMANTAN_BOUNDS.minLat && lat <= KALIMANTAN_BOUNDS.maxLat &&
            lng >= KALIMANTAN_BOUNDS.minLng && lng <= KALIMANTAN_BOUNDS.maxLng;
    }

    // Fungsi untuk mendapatkan latitude dan longitude dari alamat menggunakan Nominatim API
    function getLatLngFromNominatim(address) {
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        if (!latitudeInput || !longitudeInput) {
            return;
        }

        if (!address.trim()) {
            latitudeInput.value = '';
            longitudeInput.value = '';
            return;
        }

        const viewbox = `${KALIMANTAN_BOUNDS.minLng},${KALIMANTAN_BOUNDS.maxLat},${KALIMANTAN_BOUNDS.maxLng},${KALIMANTAN_BOUNDS.minLat}`;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&viewbox=${viewbox}&bounded=1&q=${encodeURIComponent(address)}`)
            .then(response => response.json())
            .then(data => {
                if (!Array.isArray(data) || data.length === 0) {
                    latitudeInput.value = '';
                    longitudeInput.value = '';
                    return;
                }

                const latitude = parseFloat(data[0].lat);
                const longitude = parseFloat(data[0].lon);

                if (!isInKalimantan(latitude, longitude)) {
                    latitudeInput.value = '';
                    longitudeInput.value = '';
                    return;
                }

                // Isi nilai latitude dan longitude pada input field yang sesuai
                latitudeInput.value = latitude;
                longitudeInput.value = longitude;
            })
            .catch(error => {
                latitudeInput.value = '';
                longitudeInput.value = '';
                console.error('Error:', error);
            });
    }

    // Fungsi untuk menangani perubahan pada input field wilayah
    function handleAddressChange() {
        // Dapatkan nilai wilayah yang dimasukkan pengguna
        const address = document.getElementById('wilayah').value;

        // Panggil fungsi untuk mendapatkan latitude dan longitude berdasarkan alamat
        getLatLngFromNominatim(address);
    }

    // Tambahkan event listener untuk menangani perubahan pada input field wilayah
    const wilayahInput = document.getElementById('wilayah');
    if (wilayahInput) {
        wilayahInput.addEventListener('keyup', handleAddressChange);
    }
</script>


  <script>
    new DataTable('#example', {
    pagingType: 'simple_numbers'
});
$(document).ready(function() {
    if ( ! $.fn.DataTable.isDataTable( '#example' ) ) {
        $('#example').DataTable( {
            responsive: true
        } );
    }
} );

  </script>
</body>

</html>
