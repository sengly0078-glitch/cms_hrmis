@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <!-- Table Section -->
            <div class="col-md-8 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-0">Gallery List</h4>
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
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    បង្ហាញពី {{ $galleries->firstItem() }} ដល់ {{ $galleries->lastItem() }} នៃទិន្នន័យសរុប
                                    {{ $galleries->total() }}
                                </div>
                                <div>
                                    {{ $galleries->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Create New Gallery Form Section -->
            <div class="col-md-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">New Gallery</h4>
                        </div>
                        <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control text-light" name="title"
                                    placeholder="Enter title name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Order</label>
                                <input type="number" class="form-control text-light" name="order" placeholder="Enter order"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-control text-dark bg-secondary" name="status" required>
                                    <option value="1">Active</option>
                                    <option value="2">Inactive</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control text-light" id="image" name="image" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block text-start">Preview</label>
                                <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALgAAACUCAMAAAAXgxO4AAAAaVBMVEX///9NTU0xMTFKSkpQUFCQkJA8PDy8vLyZmZkqKirLy8vk5ORaWlr8/Pza2tpBQUH29va2trY2NjapqamIiIjU1NTq6upVVVXCwsJycnIlJSUXFxd7e3tiYmIAAADw8PAeHh4MDAxqamopmcjyAAAEuElEQVR4nO2bi3LqIBBAISAaFTfvqNWbtv//kXchWqNJ0I4B7cyemdvptRKOuLBLHowRBEEQBEEQBEEQBEEQBEEQBEG8Bct0HpB0OZG2ZsUHqGDAR4FdTiM+izkXoeDxbDrxSIYy51xGU4kzIy5EXUvv1LUQRnwStBXnqlwGoFR2xCcZ8pN4PMGhHiCeVjxuxacKPQcoHk854jzEiBtbXL+mDRUZKlQkxTiJPwSJk/iDkPgD4hrfkTRN0v6mn+szqDhbpcV6fchL+78/I67Z9hhFACrm6fP9hRzxZQRcCi4lqPzp3oKJa7YBs2/BHRL+g/mzXYYSx4ieZVxya467jUPzZG/hQqU6YqC05ugOmyd7Cye+qcXJ28R5tHyyz4DiayEFPxNtXX3qnx+jBBLHEN+s+cVbRKXjQPp8PAfBJidrdmCmZQvIletQzfKuUMDlMD+vKoiaJa4+Z/fnbsAEVK0BxXGCSiHEZiTla3OY7T7bOT8YC5s5qz0uiBjoAiLMPyPi+OrKnKUq7hQzQWuVagfKnPerSzbapWbJGnC9/Ji7ewspjmGwzItisbVF7ciAar0As2yKyH32O2xZiyTJ5ffbv9sPNFfClgVwdC4877QD0nbVBGhXep4Vrgn6TuLWQqpTXSBFvHBM0LcSby8NnEtIyfeOMA8hPjYP++9jW3UuC4w4wIqNub3TiOOedA38AprvEjYiF0Q8ffAIyUHxK3GZjV4tCSCu5b8Ht5j5p+yKYxkscXc6HGj+xatdxKOHxny551eYLSrAyI7Do7i22bHaYVE42v2lMb5TCMlvwabJoJ5PcZtPvttEiOvDnT6aA/C+OOodQotb71qddw7VncZ5hjmnZ46L4rCf11DBbx/zoLQbH9i5zbeRMBVvTxwj3ZyE6Ql6Em87Kuvzsozq0aEZ2zzgyysJA3Fy/rbKvqA/cc3KSzrBAhuLprHSA18+qlFv3Ogdk14bb6Gi2VJ0BhEzuIzy0X7SvexFSYeBq/a+xDXb7K+mGq51Mh7e1eBnzCTvx/cl0GXcS2FexDFO9Dbri4gsve3KxtTqCAO6nXZcqPImznyIG+/5wAAKDvy2UDXiSZE5vW3b400i8DTiKcDQyobmm35feeaYmG1LKdTheoL6ifHyi/ezoA15BTeNMFC+uHNmWnMu99dh7kV89TE6hBLWTXdngUnqfpzYj83/pV1NL+Ib5eg/w++8I54U42++aapWHVE/4s5F4uq8oc5dmacDxrn6rnyLO0YcoznqRGvJx1P9rblQi4tnaHHLV9qu9bhZE+BIPD33z/znFNhLxKW9HmEMilg+OOC2Xee83EvEMWCWduDSz/oXA273QxV73YhjnENtElEpBmtwh7g0eagV93FP1t0RNzV2w6pvd4kySDtB9YtChdsa296J+2uy9ozBy8Rl9g1D2/q77QBsofgycTRwleCjiBpk8spQOWn83hyDpdAvDJUnkNHmb4pz5UNc/lFx3o6438cMrPi0Cai9f7yMI6/E5eS3Ycch7zuc9MZ3ybNmFYBmwmck2OmplOM6AEeY7qkU9mefAzqJh2JK8T/6rBvuaGaLgMwevQxJEARBEARBEARBEARBEARBEARBDPMfDnBgrz9lSF4AAAAASUVORK5CYII="
                                    id="preview" alt="Image Preview" class="img-fluid rounded"
                                    style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="modal-footer px-0 pb-0">
                                <button type="submit" class="btn btn-primary">Save changes</button>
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