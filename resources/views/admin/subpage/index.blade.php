@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Sub Page List</h4>
                            @can('edit-user')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addMainModal">
                                    Add New Sub page
                                </button>
                            @endcan
                        </div>

                        {{-- MOVE THE MODAL HERE: Right at the bottom of your file, outside of cards/tables --}}
                        <div class="modal fade" id="addMainModal" tabindex="-1" aria-labelledby="addMainModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                                <div class="modal-content bg-dark text-light">
                                    <!-- Added dark theme classes matching Corona admin style -->
                                    <form action="{{ route('sub.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addMainModalLabel">Add New Sub Page</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="name_kh" class="form-label">Name Kh</label>
                                                <input type="text" class="form-control text-light" id="name_kh"
                                                    name="name_kh" placeholder="Enter Khmer name" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="name_en" class="form-label">Name En</label>
                                                <input type="text" class="form-control text-light" id="name_en"
                                                    name="name_en" placeholder="Enter English name" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="main_page_id" class="form-label">Main Page Name</label>
                                                <select class="form-control text-light bg-dark" data-choices id="main_page_id" name="main_page_id"
                                                    required>
                                                    <option value=""> Select main page</option>
                                                    @foreach ($mainpages as $main)
                                                    
                                                    <option value="{{ $main->id }}">{{ $main->name_kh }}</option>

                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="slug" class="form-label">Slug</label>
                                                <input type="text" class="form-control text-light" id="slug" name="slug"
                                                    placeholder="Auto-generated if empty" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="level" class="form-label">Level</label>
                                                <input type="number" class="form-control text-light" id="level" name="level"
                                                    placeholder="Enter level" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-control text-dark bg-secondary" id="status" name="status"
                                                    required>
                                                    <option value="1" selected>Active</option>
                                                    <option value="2">Inactive</option>
                                                </select>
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
                                        <th> Name Kh </th>
                                        <th> Name En </th>
                                        <th> Main Page Name </th>
                                        <th> Level </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subpages as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td> {{ $item->name_kh }} </td>
                                            <td> {{ $item->name_en }} </td>
                                            <td> {{ $item->mainpage?->name_kh }} </td>
                                            <td> {{ $item->level }} </td>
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
                                                            data-bs-target="#addMainModal-{{ $item->id }}">
                                                            <i class="mdi mdi-border-color"></i>
                                                        </button>
                                                    @endcan

                                                    @can('delete-user')
                                                        <a href="{{ route('sub.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan

                                                    <div class="modal fade" id="addMainModal-{{ $item->id }}" tabindex="-1"
                                                        aria-labelledby="addMainModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content bg-dark text-light">
                                                                <!-- Added dark theme classes matching Corona admin style -->
                                                                <form action="{{ route('sub.update', $item->id) }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="addMainModalLabel">Update
                                                                            New Sub Page</h5>
                                                                        <button type="button" class="btn-close btn-close-white"
                                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label for="name_kh" class="form-label">Name
                                                                                Kh</label>
                                                                            <input type="text" value="{{ $item->name_kh }}"
                                                                                class="form-control text-light" id="name_kh"
                                                                                name="name_kh" placeholder="Enter Khmer name"
                                                                                required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="name_en" class="form-label">Name
                                                                                En</label>
                                                                            <input type="text" value="{{ $item->name_en }}"
                                                                                class="form-control text-light" id="name_en"
                                                                                name="name_en" placeholder="Enter English name"
                                                                                required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="main_page" class="form-label">Main Page
                                                                                Name</label>
                                                                            <select class="form-control text-light bg-dark"
                                                                                id="main_page_id" name="main_page_id" required>
                                                                                @foreach ($mainpages as $main)

                                                                                    <option value="{{ $main->id }}" {{ $item->main_page_id == $main->id ? 'selected' : '' }}>
                                                                                        {{ $main->name_kh }}</option>

                                                                                @endforeach
                                                                            </select>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="slug" class="form-label">Slug</label>
                                                                            <input type="text" value="{{ $item->slug }}"
                                                                                class="form-control text-light" id="slug"
                                                                                name="slug"
                                                                                placeholder="Auto-generated if empty" required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="level" class="form-label">Level</label>
                                                                            <input type="number" value="{{ $item->level }}"
                                                                                class="form-control text-light" id="level"
                                                                                name="level" placeholder="Enter level" required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="status"
                                                                                class="form-label">Status</label>
                                                                            <select class="form-control text-dark bg-secondary"
                                                                                id="status" name="status" required>
                                                                                <option value="1" {{ $item->status == '1' ? 'selected' : ''}}>Active</option>
                                                                                <option value="2" {{ $item->status == '2' ? 'selected' : ''}}>Inactive</option>
                                                                            </select>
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
                                    បង្ហាញពី {{ $subpages->firstItem() }} ដល់ {{ $subpages->lastItem() }} នៃទិន្នន័យសរុប {{ $subpages->total() }}
                                </div>
                                <div>
                                    {{ $subpages->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection