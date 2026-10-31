@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Role List</h4>
                            @can('edit-user')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addMainModal">
                                    Add Role
                                </button>
                            @endcan
                        </div>

                        {{-- MOVE THE MODAL HERE: Right at the bottom of your file, outside of cards/tables --}}
                        <div class="modal fade" id="addMainModal" tabindex="-1" aria-labelledby="addMainModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-dark text-light">
                                    <!-- Added dark theme classes matching Corona admin style -->
                                    <form action="{{ route('role.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addMainModalLabel">Add New Role</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="name" class="form-label">Role Name</label>
                                                <input type="text" class="form-control text-light" id="name" name="name"
                                                    placeholder="Enter Khmer name" required>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-light fw-semibold">Permission</label>
                                                <div class="p-3 border border-secondary rounded"
                                                    style="background-color: rgba(255, 255, 255, 0.02);">

                                                    <!-- Select all Checkbox -->
                                                    <div class="form-check mb-3">
                                                        <input type="checkbox" class="form-check-input" id="checkAll">
                                                        <label for="checkAll" class="form-check-label fw-bold text-primary">
                                                            Select all
                                                        </label>
                                                    </div>

                                                    <div class="row g-2" style="padding-left: 20px;">
                                                        @foreach ($permission as $per)
                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input type="checkbox"
                                                                        class="form-check-input permission-check"
                                                                        name="permission[]" value="{{ $per->id }}"
                                                                        id="perm_{{ $per->id }}">
                                                                    <label for="perm_{{ $per->id }}"
                                                                        class="form-check-label text-light">
                                                                        {{ $per->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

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
                                        <th> Role Name </th>
                                        <th> Permission </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($data as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td> {{ $item->name }} </td>
                                            <td>
                                                @forelse ($item->permissions as $per)
                                                    <span class="badge badge-outline-info text-light">{{ $per->name }}</span>
                                                @empty
                                                    <span class="text-muted">No Permissions</span>
                                                @endforelse
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('edit-user')
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                                            style="margin-right: 8px;" data-bs-toggle="modal"
                                                            data-bs-target="#addMainModal-{{ $item->id }}">
                                                            <i class="mdi mdi-border-color"></i>
                                                        </button>
                                                    @endcan

                                                    @can('delete-user')
                                                        <a href="{{ route('role.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan

                                                    <div class="modal fade" id="addMainModal-{{ $item->id }}" tabindex="-1"
                                                        aria-labelledby="addMainModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content bg-dark text-light">
                                                                <!-- Added dark theme classes matching Corona admin style -->
                                                                <form action="{{ route('role.update', $item->id) }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="addMainModalLabel">Update
                                                                            Role</h5>
                                                                        <button type="button" class="btn-close btn-close-white"
                                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label for="name" class="form-label">Role
                                                                                Name</label>
                                                                            <input type="text" value="{{ $item->name }}"
                                                                                class="form-control text-light" id="name"
                                                                                name="name" placeholder="Enter Khmer name"
                                                                                required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label
                                                                                class="form-label text-light fw-semibold">Permission</label>
                                                                            <div class="p-3 border border-secondary rounded"
                                                                                style="background-color: rgba(255, 255, 255, 0.02);">

                                                                                <!-- Select all Checkbox -->
                                                                                <div class="form-check mb-3">
                                                                                    <input type="checkbox"
                                                                                        class="form-check-input" id="checkAll">
                                                                                    <label for="checkAll"
                                                                                        class="form-check-label fw-bold text-primary">
                                                                                        Select all
                                                                                    </label>
                                                                                </div>

                                                                                <div class="row g-2"
                                                                                    style="padding-left: 20px;">
                                                                                    @foreach ($permission as $per)
                                                                                        <div class="col-12">
                                                                                            <div class="form-check">
                                                                                                <input type="checkbox"
                                                                                                    class="form-check-input permission-check"
                                                                                                    name="permission[]"
                                                                                                    value="{{ $per->id }}"
                                                                                                    id="perm_{{ $per->id }}" {{ $item->hasPermissionTo($per->name) ? 'checked' : '' }}>
                                                                                                <label for="perm_{{ $per->id }}"
                                                                                                    class="form-check-label text-light">
                                                                                                    {{ $per->name }}
                                                                                                </label>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>

                                                                            </div>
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
                                    បង្ហាញពី {{ $data->firstItem() }} ដល់ {{ $data->lastItem() }} នៃទិន្នន័យសរុប
                                    {{ $data->total() }}
                                </div>
                                <div>
                                    {{ $data->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('checkAll').addEventListener('click', function () {
            let checkboxes = document.querySelectorAll('.permission-check');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection