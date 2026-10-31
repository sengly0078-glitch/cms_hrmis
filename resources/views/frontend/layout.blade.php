<!DOCTYPE html>
<html lang="km">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    អគ្គលេខាធិការដ្ឋាននាយកដ្ឋានធនធានមនុស្ស
  </title>
  <link rel="icon" type="image/png" href="{{ asset('frontend/assets/imagecms/MEoys.png') }}">
  <meta name="description" content="គេហទំព័រផ្លូវការសម្រាប់ព័ត៌មានអប់រំជាតិ">
  <!-- Google Fonts - Khmer -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&family=Battambang:wght@400;700&display=swap"
    rel="stylesheet">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Custom CSS -->
  <!-- {{ asset('') }} -->
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">

  <link rel="stylesheet" href="{{ asset('frontend/assets/css/office.css') }}">

  <!-- advertising  -->
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/advertsiting.css') }}">

  <link rel="stylesheet" href="{{ asset('frontend/assets/css/contact.css') }}">

  <!-- news detail  -->
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/news-detail.css') }}">

  <style>
    body {
      font-family: 'Khmer OS Battambang', sans-serif;
      color: var(--navy);
      font-size: 15px;
      line-height: 1.6;
    }

    .main-navbar .navbar-nav .nav-link {
      font-family: 'Khmer OS Battambang', sans-serif;
      font-size: 16px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
  </style>
</head>

<body>
  <!-- ===================== HEADER ===================== -->
  @include('frontend.body.header')

  @yield('content')
  <!-- ===================== FOOTER ===================== -->
  @include('frontend.body.footer')

  <!-- Back to top -->
  <button class="back-to-top" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

  <!-- Toast container -->
  <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1080;"></div>

  <!-- Lightbox modal -->
  <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-transparent border-0">
        <button type="button" class="btn-close btn-close-white ms-auto me-2 mt-2" data-bs-dismiss="modal"
          aria-label="Close"></button>
        <img id="lightboxImage" src="" alt="Gallery preview" class="img-fluid rounded">
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom JS -->
  <script src="{{ asset('frontend/assets/js/app.js') }}"></script>

  <!-- office  -->
  {{--
  <script src="{{ asset('frontend/assets/js/office.js') }}"></script>
  --}}

  <!-- advertising  -->
  <script src="{{ asset('frontend/assets/js/advertising.js') }}"></script>

  <!-- Toastr CSS & JS CDN  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <!-- toastr  -->
  <script>
    @if(Session::has('message'))
      var type = "{{ Session::get('alert-type', 'info') }}";
      switch (type) {
        case 'info':
          toastr.info("{{ Session::get('message') }}");
          break;
        case 'success':
          toastr.success("{{ Session::get('message') }}");
          break;
        case 'warning':
          toastr.warning("{{ Session::get('message') }}");
          break;
        case 'error':
          toastr.error("{{ Session::get('message') }}");
          break;
      }
    @endif
  </script>

<!-- change language  -->
  <script>
    function changeLanguage(selectElement) {
      const url = selectElement.value;
      if (url) {
        window.location.href = url;
      }
    }
  </script>
</body>

</html>