@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Setting</h4>
                        </div>

                        <form class="forms-sample"
                            action="{{ isset($settings) ? route('setting.update') : route('setting.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Name (Kh)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="name_kh"
                                            value="{{ old('name_kh', $settings->name_kh ?? '') }}" name="name_kh"
                                            placeholder="Name Khmer">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Name (En)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="name_en"
                                            value="{{ old('name_en', $settings->name_en ?? '') }}" name="name_en"
                                            placeholder="Name English">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Address (Kh)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="address_kh"
                                            value="{{ old('address_kh', $settings->address_kh ?? '') }}" name="address_kh"
                                            placeholder="Address Khmer">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Address (En)</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="address_en"
                                            value="{{ old('address_en', $settings->address_en ?? '') }}" name="address_en"
                                            placeholder="Address English">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Phone</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="phone" name="phone"
                                            value="{{ old('phone', $settings->phone ?? '') }}" placeholder="Phone Number">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Email</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control text-light bg-dark" id="email" name="email"
                                            value="{{ old('email', $settings->email ?? '') }}" placeholder="Email Address">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group row">
                                    <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Facebook </label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control text-light bg-dark" id="facebook"
                                            value="{{ old('facebook', $settings->facebook ?? '') }}" name="facebook"
                                            placeholder="Facebook URL">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Input Upload Logo -->
                                <div class="col-md-6 form-group row">
                                    <label for="logo" class="col-sm-3 col-form-label">Logo</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control text-light bg-dark" name="logo"
                                            value="{{ old('logo', $setting->logo ?? '') }}" id="logo">
                                    </div>
                                </div>

                                <!-- Display Current Logo & Preview -->
                                <div class="col-md-6 form-group row">
                                    <label class="col-sm-3 col-form-label">Preview</label>
                                    <div class="col-sm-9">
                                        @if(isset($settings) && $settings->logo)
                                            <div class="mb-2" id="current_logo_box">
                                                <img src="{{ asset($settings->logo) }}" width="120" class="img-fluid rounded"
                                                    alt="Current Logo">
                                            </div>
                                        @endif

                                        <img id="logo_preview" src="" alt="Logo Preview" class="img-fluid rounded"
                                            style="width: 120px; height: 120px; object-fit: cover; display: none;">
                                    </div>
                                </div>
                            </div>
                            @can('edit-user')
                                <button type="submit" class="btn btn-primary mr-2">Submit</button>
                            @endcan
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Script -->
    <script>
        // Preview for Settings Logo
        const logoInput = document.getElementById('logo');
        if (logoInput) {
            logoInput.addEventListener('change', function (event) {
                const input = event.target;
                const preview = document.getElementById('logo_preview');
                const currentLogoBox = document.getElementById('current_logo_box');

                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';

                        // បើមានរូបចាស់ អាចលាក់វាជាបណ្តោះអាសន្ន ឬទុកក៏បាន (ទីនេះខ្ញុំលាក់ដើម្បីឱ្យឃើញរូប Preview ច្បាស់)
                        if (currentLogoBox) {
                            currentLogoBox.style.display = 'none';
                        }
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        }

        // Preview for Edit Forms (Organization Chart / Dynamic Modals)
        document.querySelectorAll('.image-input').forEach(function (input) {
            input.addEventListener('change', function (event) {
                const itemId = event.target.getAttribute('data-id');
                const preview = document.getElementById('preview-' + itemId);

                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(event.target.files[0]);
                }
            });
        });
    </script>
@endsection