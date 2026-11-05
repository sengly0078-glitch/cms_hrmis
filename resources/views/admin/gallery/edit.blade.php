@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <!-- Table Section -->
            <div class="col-md-8 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Title </th>
                                        <th> Image </th>
                                        <th> Order </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($galleries as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td> {{ $item->title }} </td>
                                            <td>
                                                <img src="{{ asset('images/galleries/' . $item->image) }}" class="rounded"
                                                    style="width: 70px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td> {{ $item->order }} </td>
                                            <td>
                                                @can('edit-user')
                                                    <a href="{{ route('gallery.edit', $item->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="mdi mdi-border-color"></i>
                                                    </a>
                                                @endcan

                                                @can('delete-user')
                                                    <a href="{{ route('gallery.delete', $item->id) }}" id="delete"
                                                        class="btn btn-sm btn-outline-danger">
                                                        <i class="mdi mdi-delete"></i>
                                                    </a>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="badge badge-outline-warning">No Data Found</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create New Gallery Form Section -->
            <div class="col-md-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Update Gallery</h4>
                        </div>
                        <form action="{{ route('gallery.update', $gallery->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" value="{{ $gallery->title }}" class="form-control text-light"
                                    name="title" placeholder="Enter title name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Order</label>
                                <input type="number" value="{{ $gallery->order }}" class="form-control text-light"
                                    name="order" placeholder="Enter order" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control text-dark bg-secondary" name="status" required>
                                    <option value="1" {{ $gallery->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="2" {{ $gallery->status == 2 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control text-light" id="image" name="image">
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block text-start">Preview</label>
                                <img src="{{ asset('images/galleries/' . $gallery->image) }}" id="preview"
                                    alt="Image Preview" class="img-fluid rounded" style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="modal-footer px-0 pb-0">
                                <a href="{{ route('gallery.index') }}" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Script -->
    <script>
        // Preview for Add Form
        const addImageInput = document.getElementById('image');
        if (addImageInput) {
            addImageInput.addEventListener('change', function (event) {
                const input = event.target;
                const preview = document.getElementById('preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        }

        // Preview for Edit Forms (Dynamic)
        document.querySelectorAll('.image-input').forEach(function (input) {
            input.addEventListener('change', function (event) {
                const itemId = event.target.getAttribute('data-id');
                const preview = document.getElementById('preview-' + itemId);

                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                    }
                    reader.readAsDataURL(event.target.files[0]);
                }
            });
        });
    </script>
@endsection