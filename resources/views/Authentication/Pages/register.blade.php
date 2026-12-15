@extends('Authentication.layouts')

@section('pages')
<div class="container-scroller d-flex">
    <div class="container-fluid page-body-wrapper full-page-wrapper d-flex">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <h4>Register Admin</h4>
              <form class="pt-3" method="POST" action="/register">
                @csrf
                <div class="form-group">
                  <input name="email" type="email" class="form-control form-control-lg" id="exampleInputEmail1" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input name="name" type="text" class="form-control form-control-lg" id="exampleInputEmail1" placeholder="Username" required>
                  </div>
                <div class="form-group">
                  <input name="password" type="password" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Password" required>
                </div>
                <div class="mt-3">
                  <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" href="../../index.html">Register</button>
                </div>
                @if (! Auth::user() )
                <div class="text-center mt-4 font-weight-light">
                  Sudah memiliki akun? <a href="/" class="text-primary">Login</a>
                </div>

                @else
                <div class="text-center mt-4 font-weight-light">
                    <a href="home" class="text-primary"> kembali ke dashboard?</a>
                </div>
                @endif
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
@endsection
