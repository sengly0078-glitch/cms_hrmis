@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Slider List</h4>
                            @can('edit-user')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addSliderModal">
                                    Add New Slider
                                </button>
                            @endcan
                        </div>

                        {{-- MOVE THE MODAL HERE: Right at the bottom of your file, outside of cards/tables --}}
                        <div class="modal fade" id="addSliderModal" tabindex="-1" aria-labelledby="addSliderModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
                                <div class="modal-content bg-dark text-light">
                                    <form action="{{ route('slider.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addSliderModalLabel">Add New Slider</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <!-- Title -->
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Title</label>
                                                <input type="text" class="form-control text-light" id="title" name="title"
                                                    placeholder="Enter title name" required>
                                            </div>

                                            <!-- Description -->
                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control text-light" id="description"
                                                    name="description" placeholder="Enter description" rows="3"></textarea>
                                            </div>

                                            <!-- Order & Status Row (Properly structured in columns) -->
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="order" class="form-label">Order</label>
                                                    <input type="number" class="form-control text-light" id="order"
                                                        name="order" placeholder="Enter order" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select class="form-control text-dark bg-secondary" id="status"
                                                        name="status" required>
                                                        <option value="1" selected>Active</option>
                                                        <option value="2">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Image & Preview Row -->
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="image" class="form-label">Image</label>
                                                    <input type="file" class="form-control text-light" id="image"
                                                        name="image" placeholder="Select image" required>
                                                </div>
                                                <div class="col-md-6 mb-3 text-center">
                                                    <label for="preview"
                                                        class="form-label d-block text-start">Preview</label>
                                                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALwAAACUCAMAAAAeaLPCAAAAY1BMVEX///9NTU06OjpGRkZBQUHu7u7y8vJ5eXlUVFSCgoLFxcX8/PxQUFBKSkrW1tY1NTUjIyOLi4tqampbW1svLy+ysrKYmJjg4OCioqLm5uYAAAAbGxspKSlzc3O9vb2oqKgODg7Lk9rjAAAEx0lEQVR4nO2b2ZKqMBBAs4HRbAqo4wzo/P9X3k5Qx4VFSwh6q8/DVDkCObZN0omEEARBEARBEARBEARBEARBEARBkKFRaRKZVA3nni1ZVJbZcPbpzBkeEeNm6VDuIM80jYhmw8krkIdLikhAUyA/TNqoEHnJ6WoehRXlMkR+CP1aXpt8gGs9RG70sPJOcxlejA+RXLthI09r+bHxwpChA6cNNVHkPdIMLa9jyg+c8yj/ICh/BOWfAeWP/O/y/pCttUndoHqx1bjyiiTrKte62mwHaC925LczwQQ3wuWLARqMK59kzkhqqKSc2dcbjCgPRWxV1LM3o7UR25cbjSlPtt8w6zza0/Lr5Qajps2m1Po8P+fm5QajRh7erOW1D/3y5VajRv56XeQn7WpVPTAQxJNXXh56mhOm7LmWeid5RdY/2pxjz3oWGRb9SlHTJin5+YbV5b4zsLZc9zYYVV59FfXtCp+AZUmLvPIX2mWO2z6tuCNsOi+ohK6GGkatH7UaLwP2asO0yHZvJa/S1Q/j0Mcvta0j3HiUIvvSGO1WPVaxq0qym2d5PluQek2t5SgrQq/08/VOka+r+MSvSreZ+3fSHK6iIbmK7trzzWZSKvTvq/JUQrC2uzrwhvJk707dKXVV1zD8ZvIh4cGpHg2gEmJdteebycOdkFbuVDeDPWf79qPjyLd2LPeXUBt39auWEJa06UWK/ONzvoUzl+4axqqk7dg48lY8Ot9OBL/9ObGYTxp5K9mj9rPrpAklNJRozVk3qrwKZQqxXEhBezPHK0DCG0NvYWFAvnccWT64MwHdh8j7Vgvgoy6YkQ0/Qot812g4rrz/YwsRfBwUiT1sJaf0PvCasnnjWDVuzkPcF5wfu2w36zt/znSDu5+u+3WSe8XR5OsJNNnrEPeg5Oats9LwX5iq6Ab3cN+6pnnXmPK+Lg8PCJxwjfGrj4Z7ozDtD13womFmMl7a+N5hXV5EEr59t25vSP3yVnVvLyOmjX95WF7HUhuxb63i56Kpl/z75Gx193DKiGmTrk8V1p+CkPeDVb26dPB1cLs8vMfWt5rjyIf1ogNrcGFsd3vn+buDWNqZNH5plkt7c+pI8sBXk7uhLL+98/wnTTJxf/B12sBYJW8SZyx5sikaMjgoVA0PVq2c7JYPiz2uiiFPyPpb3iZ8+O59l726S5v9t27r4U/u/lT5e4ghb387Ills1OXiAST88rGn6gz1a4Tjy7sOA1McrlY+dn0Jfw4/5b68O585hTwMl5cVutqwvoT/s2ezhEwo74u0q98C98I8Lm/cxXLCBPIeLmzdv0Md7HhfH3+pr7/X5/n8RPKUZ35uAg5p5fQzD8FqU5y/tanktavqoXazlJ1Vwf2ZQp7WACeShwHMVf7LXxSh/3lGHuYFx/nsVJH3zzDD3GT7XNSPsEM905lOHuYmhzDxex5zXEiZTh5CLjJhGoqIXjTjYSliwsiDtegu4dswkmVq4rTxhWLX7KldnurlZtrIv4T2vf2nytOPlnejyNOPlvcP/9vRt0uVdoTn5+ttF8lidJKwc2HgbRcxN7wMvmck4lYjY7QYSp588iYv8tnb6z56Y+Nnbyn95M28CIIgCIIgCIIgCIIgCIIgCIIgZ/4Byr9wOJ7t8lEAAAAASUVORK5CYII="
                                                        id="preview" alt="Image Preview" class="img-fluid rounded"
                                                        style="height: 150px; object-fit: cover;">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Image </th>
                                        <th> Title </th>
                                        <th> Order </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sliders as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td>
                                                <img src="{{ asset('images/sliders/' . $item->image) }}" width="250"
                                                    class="rounded" style="width: 70px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td> {{ $item->title }} </td>
                                            <td> {{ $item->order }} </td>
                                            <td>
                                                @if ($item->status == 1)
                                                    <div class="badge badge-outline-success">Active</div>
                                                @else
                                                    <div class="badge badge-outline-danger">Inactive</div>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('edit-user')
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                                            style="margin-right: 8px;" data-bs-toggle="modal"
                                                            data-bs-target="#editSliderModal-{{ $item->id }}">
                                                            <i class="mdi mdi-border-color"></i>
                                                        </button>
                                                    @endcan

                                                    @can('delete-user')
                                                        <a href="{{ route('slider.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan

                                                    <div class="modal fade" id="editSliderModal-{{ $item->id }}" tabindex="-1"
                                                        aria-labelledby="editSliderModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
                                                            <div class="modal-content bg-dark text-light">
                                                                <!-- Added dark theme classes matching Corona admin style -->
                                                                <form action="{{ route('slider.update', $item->id) }}" method="POST"
                                                                    enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="addSliderModalLabel">Update Slider</h5>
                                                                        <button type="button" class="btn-close btn-close-white"
                                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <!-- Title -->
                                                                        <div class="mb-3">
                                                                            <label for="title" class="form-label">Title</label>
                                                                            <input type="text" class="form-control text-light"
                                                                                id="title" name="title" value="{{ $item->title }}"
                                                                                placeholder="Enter title name" required>
                                                                        </div>

                                                                        <!-- Description -->    
                                                                        <div class="mb-3">
                                                                            <label for="description"
                                                                                class="form-label">Description</label>
                                                                            <textarea class="form-control text-light"
                                                                                id="description" name="description"
                                                                                placeholder="Enter description"
                                                                                rows="3">{{ $item->description }}</textarea>
                                                                        </div>

                                                                        <!-- Order & Status Row (Properly structured in columns) -->
                                                                        <div class="row">
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="order"
                                                                                    class="form-label">Order</label>
                                                                                <input type="number"
                                                                                    class="form-control text-light" id="order" value="{{ $item->order }}"
                                                                                    name="order" placeholder="Enter order"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="status"
                                                                                    class="form-label">Status</label>
                                                                                <select
                                                                                    class="form-control text-dark bg-secondary"
                                                                                    id="status" name="status" required>
                                                                                    <option value="1" {{ $item->status == 1 ? 'selected' : '' }}>Active</option>
                                                                                    <option value="2" {{ $item->status == 2 ? 'selected' : '' }}>Inactive</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <!-- Image & Preview Row -->
                                                                        <div class="row">
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="image-{{ $item->id }}"
                                                                                    class="form-label">Image</label>
                                                                                <input type="file"
                                                                                    class="form-control text-light image-input" id="image-{{ $item->id }}"
                                                                                    name="image" data-id="{{ $item->id }}" placeholder="Select image">
                                                                            </div>
                                                                            <div class="col-md-6 mb-3 text-center">
                                                                                <label for="preview-{{ $item->id }}"
                                                                                    class="form-label d-block text-start">Preview</label>
                                                                                <img src="{{ asset('images/sliders/' . $item->image) }}"
                                                                                    id="preview-{{ $item->id }}" alt="Image Preview"
                                                                                    class="img-fluid rounded"
                                                                                    style="width: 100%; height: 150px; object-fit: contain;">
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close</button>
                                                                        <button type="submit" class="btn btn-primary">Save
                                                                            changes</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                    @empty
                                            <td colspan="6" class="text-center py-4">
                                                <div class="badge badge-outline-warning">No Data Found</div>
                                            </td>
                                        @endforelse
                                    </tr>
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    បង្ហាញពី {{ $sliders->firstItem() }} ដល់ {{ $sliders->lastItem() }} នៃទិន្នន័យសរុប {{ $sliders->total() }}
                                </div>
                                <div>
                                    {{ $sliders->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- preview  -->
    <script>
        // Preview សម្រាប់ Add Form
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

        // Preview សម្រាប់ Edit Forms ទាំងអស់ (Dynamic)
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