<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CMS HRMIS</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/owl-carousel-2/owl.carousel.min.css') }}">
    <link rel="stylesheet" href=" {{ asset('backend/assets/vendors/owl-carousel-2/owl.theme.default.min.css') }}">
    <!-- End plugin css for this page -->
    <!-- Layout styles -->
    <link rel="stylesheet" href=" {{ asset('backend/assets/css/style.css') }}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href=" {{ asset('frontend/assets/imagecms/MEoys.png') }}" />

    <!-- Toastr CSS (ចាំបាច់ត្រូវមានទីនេះ) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS -->
    <style>
        .ql-container.ql-snow {
            background-color: #ffffff !important;
            color: #000000 !important;
        }

        .ql-toolbar.ql-snow {
            background-color: #f8f9fa !important;
        }

        .swal2-popup {
            padding: 30px !important;
        }

        .swal2-icon {
            margin: 20px auto 15px auto !important;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        @include('admin.body.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('admin.body.header')
            <div class="main-panel">
                @yield('content')
                @include('admin.body.footer')
            </div>
        </div>
    </div>

    <!-- plugins:js -->
    <script src=" {{ asset('backend/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <!-- Plugin js for this page -->
    <script src=" {{ asset('backend/assets/vendors/chart.js/Chart.min.js') }}"></script>
    <script src=" {{ asset('backend/assets/vendors/progressbar.js/progressbar.min.js') }}"></script>
    <script src=" {{ asset('backend/assets/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
    <script src=" {{ asset('backend/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src=" {{ asset('backend/assets/vendors/owl-carousel-2/owl.carousel.min.js') }}"></script>
    <!-- inject:js -->
    <script src=" {{ asset('backend/assets/js/off-canvas.js') }}"></script>
    <script src=" {{ asset('backend/assets/js/hoverable-collapse.js') }}"></script>
    <script src=" {{ asset('backend/assets/js/misc.js') }}"></script>
    <script src=" {{ asset('backend/assets/js/settings.js') }}"></script>
    <script src=" {{ asset('backend/assets/js/todolist.js') }}"></script>
    <script src=" {{ asset('backend/assets/js/dashboard.js') }}"></script>

    <!-- preview  -->
    <script>
        previewImage = (event) => {
            const input = event.target;
            const preview = document.getElementById('preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '#';
            }
        }
    </script>

    <!-- ajax  -->
    <script>
        $(document).ready(function () {
            $('#main_page_id').on('change', function () {
                var mainPageId = $(this).val();

                $('#sub_page_id').empty();
                $('#sub_page_id').append('<option selected disabled>Loading...</option>');

                if (mainPageId) {
                    $.ajax({
                        url: "{{ route('post.getSubpage', ':id')  }}".replace(':id', mainPageId),
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $('#sub_page_id').html('<option selected disabled>Select Sub Page</option>');
                            if (data.length > 0) {
                                $.each(data, function (key, value) {
                                    $('#sub_page_id').append('<option value="' + value.id + '">' + value.name_kh + '</option>');
                                });
                            } else {
                                $('#sub_page_id').append('<option selected disabled>No Sub Pages Found</option>');
                            }
                        },
                        error: function () {
                            $('#sub_page_id').html('<option selected disabled>Error loading data</option>');
                        }
                    });
                } else {
                    $('#sub_page_id').html('<option selected disabled>Select Sub Page</option>');
                }
            });
        });
    </script>

    <!-- Toastr JS (ចាំបាច់ត្រូវដាក់មុនកូដเรียกប្រើ Toastr) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Toastr Script -->
    @if (Session::has('message'))
        <script>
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
        </script>
    @endif

    <!-- SweetAlert Delete Confirmation -->
    <script>
        $(document).on('click', '#delete', function (e) {
            e.preventDefault();
            const link = $(this).attr('href');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                }
            });
        });
    </script>
</body>

</html>