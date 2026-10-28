<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>CMS HRMIS</title>
  <!-- {{ asset('backend/') }} -->
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{ asset('backend/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/assets/vendors/css/vendor.bundle.base.css') }}">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- endinject -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="{{ asset('frontend/assets/imagecms/MEoys.png') }}" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="row w-100 m-0">
        <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
          <div class="box card col-lg-4 mx-auto">
            <form method="POST" action="{{ route('login') }}">
              @csrf
              <h3 class="card-title text-left mb-4 text-white text-center">Login</h3>
              <hr class="full-line">
              <div class="form-group mb-3">
                <label class="text-light">Email</label>
                <input id="email" type="text" name="email"
                  class="form-control p_input text-light @error('email') is-invalid @enderror"
                  placeholder="Email@gmail.com" value="{{ old('email') }}" required autofocus>

                @error('email')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>

              <div class="form-group mb-3">
                <label class="text-light">Password</label>
                <input id="password" type="password" name="password"
                  class="form-control p_input text-light @error('password') is-invalid @enderror" placeholder="password"
                  required>

                @error('password')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>

              <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary btn-block enter-btn w-100 py-2">Login</button>

                @if (Route::has('password.request'))
                  <div class="mt-2">
                    <a class="btn btn-link text-decoration-none" href="{{ route('password.request') }}">
                      {{ __('Forgot Your Password?') }}
                    </a>
                  </div>
                @endif
              </div>
            </form>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- row ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="{{ asset('backend/assets/vendors/js/vendor.bundle.base.js') }}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{ asset('backend/assets/js/off-canvas.js') }}"></script>
  <script src="{{ asset('backend/assets/js/hoverable-collapse.js') }}"></script>
  <script src="{{ asset('backend/assets/js/misc.js') }}"></script>
  <script src="{{ asset('backend/assets/js/settings.js') }}"></script>
  <script src="{{ asset('backend/assets/js/todolist.js') }}"></script>
  <!-- endinject -->
  <script src="{{ asset('backend/assets/js/theme-mode.js') }}"></script>
</body>

</html>