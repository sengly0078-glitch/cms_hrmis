@extends('admin.index')
@section('content')
    <!-- call Quill CSS & JS CDN  -->
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

    <!-- Quill Image Resize Module CDN -->
    <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0.0/image-resize.min.js"></script>
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Update New Post</h4>
                        </div>
                        <form id="editForm" action="{{ route('post.update', $posts->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="modal-body">
                                <div class="row">

                                    <!-- Main Page Selection -->
                                    <div class="col-md-6 mb-3">
                                        <label for="main_page_id" class="form-label">Main Page Name</label>
                                        <select class="form-control text-light bg-dark" id="main_page_id"
                                            name="main_page_id">
                                            <option value="">Select Main Page</option>
                                            @foreach ($mainpages as $main)
                                                <option value="{{ $main->id }}" {{ $posts->main_page_id == $main->id ? 'selected' : '' }}>{{ $main->name_kh }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Sub Page Selection (If applicable) -->
                                    <div class="col-md-6 mb-3">
                                        <label for="sub_page_id" class="form-label">Sub Page Name</label>
                                        <select class="form-control text-light bg-dark" id="sub_page_id" name="sub_page_id">
                                            <option selected disabled>Select Sub Page</option>
                                        </select>
                                    </div>
                                </div>


                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" value="{{ $posts->title }}" class="form-control text-light"
                                        id="title" name="title" placeholder="Enter post title" required>
                                </div>

                                <!-- Rich Text Editor Container -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">Content</label>
                                    <!-- Quill Editor Container -->
                                    <div id="editor-container" style="height: 250px;"></div>
                                    <!-- Hidden input must value of old data -->
                                    <input type="hidden" name="content" id="content"
                                        value="{{ old('content', $posts->content) }}">
                                </div>

                                <div class="mb-3">
                                    <label for="date" class="form-label">កាលបរិច្ឆេទ (Date)</label>
                                    <input type="date" value="{{ $posts->date }}" class="form-control text-dark bg-light"
                                        id="date" name="date" required>
                                </div>

                                <div class="row d-flex justify-content-between align-items-center">
                                    <!-- Image Upload -->
                                    <div class="col-md-8  mb-3">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-6">
                                                <label for="image" class="form-label">Image</label>
                                                <input type="file" value="{{ $posts->image }}" name="image" id="image"
                                                    class="form-control" onchange="previewImage(event)">
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label for="image" class="form-label">Preview</label>
                                                <img src="{{ $posts->image ? asset('storage/' . $posts->image) : asset('images/no-image.png') }}"
                                                    id="preview" alt="Image Preview" class="img-fluid"
                                                    style="height: 150px; object-fit: cover;">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-control text-light bg-dark" id="status" name="status" required>
                                            <option value="1" {{ $posts->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="2" {{ $posts->status == 2 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <a href="{{ route('post.index') }}" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript សម្រាប់ Quill, AJAX និង Image Preview --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // 1. access Quill Editor
            var quill = new Quill('#editor-container', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link', 'image'],
                        ['clean']
                    ],
                    // Image Resize Module
                    imageResize: {
                        displaySize: true
                    }
                }
            });

            // taken old data (Old Content) into Quill use by json_encode safely
            var oldContent = `{!! old('content', $posts->content) !!}`;
            quill.root.innerHTML = oldContent;


            // Enter data from Quill into Hidden Input when Submit Form
            var editForm = document.getElementById('editForm');
            if (editForm) {
                editForm.addEventListener('submit', function () {
                    var contentInput = document.getElementById('content');
                    if (contentInput) {
                        contentInput.value = quill.root.innerHTML;
                    }
                });
            }

            // 2. AJAX (Fetch API) for fetch Sub Page based on Main Page
            var mainPageSelect = document.getElementById('main_page_id');
            var subPageSelect = document.getElementById('sub_page_id');
            var currentSubPageId = "{{ $posts->sub_page_id }}";

            function loadSubPages(mainPageId, subPageId = null) {
                if (mainPageId) {
                    fetch("{{ url('post/get-subpage') }}/" + mainPageId)
                        .then(response => response.json())
                        .then(data => {
                            subPageSelect.innerHTML = '<option selected disabled>Select Sub Page</option>';
                            data.forEach(function (item) {
                                var selected = (item.id == subPageId) ? 'selected' : '';
                                var option = `<option value="${item.id}" ${selected}>${item.name_kh}</option>`;
                                subPageSelect.insertAdjacentHTML('beforeend', option);
                            });
                        })
                        .catch(error => console.error('Error fetching subpages:', error));
                } else {
                    subPageSelect.innerHTML = '<option selected disabled>Select Sub Page</option>';
                }
            }

            // process open Edit 
            if (mainPageSelect) {
                var initialMainPageId = mainPageSelect.value;
                if (initialMainPageId) {
                    loadSubPages(initialMainPageId, currentSubPageId);
                }

                // process when modified Main Page
                mainPageSelect.addEventListener('change', function () {
                    loadSubPages(this.value);
                });
            }
        });
    </script>

@endsection