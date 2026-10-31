@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Organization Chart Management</h4>
                            @can('edit-user')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addMainModal">
                                    Add New Member
                                </button>
                            @endcan 
                        </div>

                        <!-- ADD NEW MODAL -->
                        <div class="modal fade" id="addMainModal" tabindex="-1" aria-labelledby="addMainModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                                <div class="modal-content bg-dark text-light">
                                    <form action="{{ route('organization-chart.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addMainModalLabel">Add New Organization Member</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label for="name_kh" class="form-label">Name Kh <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control text-light" id="name_kh"
                                                        name="name_kh" placeholder="Enter Khmer name" required>
                                                </div>
    
                                                <div class="col-md-6 mb-3">
                                                    <label for="name_en" class="form-label">Name En</label>
                                                    <input type="text" class="form-control text-light" id="name_en"
                                                        name="name_en" placeholder="Enter English name">
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-md-6 mb-3">
                                                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control text-light" id="position" name="position"
                                                        placeholder="Enter position" required>
                                                </div>
    
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Supervisor (Parent)</label>
                                                    <select class="form-control text-light bg-dark" name="parent_id">
                                                        <option value="">-- Select Parent Supervisor --</option>
                                                        @foreach ($parents as $p)
                                                            <option value="{{ $p->id }}">{{ $p->name_kh }} ({{ $p->position }})</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            </div>

                                            <div class="mb-3">
                                                <label for="order" class="form-label">Order</label>
                                                <input type="number" class="form-control text-light" id="order" name="order">
                                            </div>

                                            <div class="mb-3">
                                                <label for="add_photo" class="form-label">Photo</label>
                                                <input type="file" name="photo" id="add_photo" class="form-control text-light">
                                            </div>
                                            <div class="mb-3 text-center">
                                                <img id="add_preview" src="" alt="Preview" class="img-fluid rounded" style="height: 120px; object-fit: cover; display: none;">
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

                        <!-- TABLE DATA -->
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Name Kh </th>
                                        <th> Name En </th>
                                        <th> Position </th>
                                        <th> Photo </th>
                                        <th> Supervisor (Parent) </th>
                                        <th> Order </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orgCharts as $item)
                                        <tr>
                                            <td> {{ $loop->iteration }} </td>
                                            <td> {{ $item->name_kh }} </td>
                                            <td> {{ $item->name_en }} </td>
                                            <td> {{ $item->position }} </td>
                                            <td>
                                                @if ($item->photo)
                                                    <img src="{{ asset($item->photo) }}" alt="Photo" class="rounded"
                                                        style="width: 70px; height: 70px; object-fit: cover;">
                                                @else
                                                    <span class="text-muted">No Photo</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->parent)
                                                    {{ $item->parent->name_kh }}
                                                @else
                                                    <span class="text-muted">No Supervisor</span>
                                                @endif
                                            </td>
                                            <td> {{ $item->order }} </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <!-- Edit Button -->
                                                    @can('edit-user')
                                                        <button type="button"  style="margin-right: 8px;"
                                                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center me-2"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editModal-{{ $item->id }}">
                                                            <i class="mdi mdi-border-color"></i>
                                                    </button>
                                                    @endcan

                                                    <!-- Delete Button -->
                                                    @can('delete-user')
                                                        <a href="{{ route('organization-chart.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan
                                                </div>

                                                <!-- EDIT MODAL FOR EACH ITEM -->
                                                <div class="modal fade" id="editModal-{{ $item->id }}" tabindex="-1"
                                                    aria-labelledby="editModalLabel-{{ $item->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                                                        <div class="modal-content bg-dark text-light">
                                                            <form action="{{ route('organization-chart.update', $item->id) }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="editModalLabel-{{ $item->id }}">Update Organization Member</h5>
                                                                    <button type="button" class="btn-close btn-close-white"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    <div class="row">

                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="name_kh_{{ $item->id }}" class="form-label">Name Kh</label>
                                                                            <input type="text" value="{{ $item->name_kh }}"
                                                                                class="form-control text-light" id="name_kh_{{ $item->id }}"
                                                                                name="name_kh" placeholder="Enter Khmer name"
                                                                                required>
                                                                        </div>
    
                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="name_en_{{ $item->id }}" class="form-label">Name En</label>
                                                                            <input type="text" value="{{ $item->name_en }}"
                                                                                class="form-control text-light" id="name_en_{{ $item->id }}"
                                                                                name="name_en" placeholder="Enter English name">
                                                                        </div>

                                                                    </div>

                                                                    <div class="row">

                                                                        <div class="col-md-6 mb-3">
                                                                            <label for="position_{{ $item->id }}"
                                                                                class="form-label">Position</label>
                                                                            <input type="text" value="{{ $item->position }}"
                                                                                class="form-control text-light" id="position_{{ $item->id }}"
                                                                                name="position" placeholder="Enter position"
                                                                                required>
                                                                        </div>
    
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Supervisor (Parent)</label>
                                                                            <select class="form-control text-light bg-dark"
                                                                                name="parent_id">
                                                                                <option value="">-- Select Parent Supervisor --</option>
                                                                                @foreach ($parents as $p)
                                                                                    @if($p->id != $item->id)
                                                                                        <option value="{{ $p->id }}" {{ $p->id == $item->parent_id ? 'selected' : '' }}>
                                                                                            {{ $p->name_kh }} ({{ $p->position }})
                                                                                        </option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label class="form-label">Order</label>
                                                                        <input type="number" class="form-control text-light bg-dark" name="order" value="{{ $item->order }}">
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label class="form-label">Photo</label>
                                                                        @if($item->photo)
                                                                            <div class="mb-2">
                                                                                <img src="{{ asset($item->photo) }}" class="rounded shadow-sm" alt="Current Photo"
                                                                                    style="width: 100px; height: 100px; object-fit: cover; border: 1px solid #444;">
                                                                            </div>
                                                                        @endif
                                                                        <input type="file" name="photo" class="form-control text-light image-input"
                                                                            data-id="{{ $item->id }}">
                                                                    </div>

                                                                    <div class="mb-3 text-center">
                                                                        <img id="preview-{{ $item->id }}" src="" alt="Preview" class="img-fluid rounded" style="height: 120px; object-fit: cover; display: none;">
                                                                    </div>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="badge badge-outline-warning">No Data Found</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    បង្ហាញពី {{ $orgCharts->firstItem() }} ដល់ {{ $orgCharts->lastItem() }} នៃទិន្នន័យសរុប {{ $orgCharts->total() }}
                                </div>
                                <div>
                                    {{ $orgCharts->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Script -->
    <script>
        // Preview for Add Form
        const addImageInput = document.getElementById('add_photo');
        if (addImageInput) {
            addImageInput.addEventListener('change', function (event) {
                const input = event.target;
                const preview = document.getElementById('add_preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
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
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(event.target.files[0]);
                }
            });
        });
    </script>
@endsection