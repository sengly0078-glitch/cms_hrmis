@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Document List</h4>
                            @can('edit-user')
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#addDocumentModal">
                                    Add New Document
                                </button>
                            @endcan 
                        </div>

                        {{-- MOVE THE MODAL HERE: Right at the bottom of your file, outside of cards/tables --}}
                        <div class="modal fade" id="addDocumentModal" tabindex="-1" aria-labelledby="addDocumentModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-dark text-light">
                                    <!-- Added dark theme classes matching Corona admin style -->
                                    <form action="{{ route('document.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addDocumentModalLabel">Add New Document</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body">
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                            <div class="mb-3">
                                                <label for="title" class="form-label">Title</label>
                                                <input type="text" class="form-control text-light" id="title" name="title"
                                                    placeholder="Enter document title" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="subpage" class="form-label">Sub Page Name</label>
                                                <select class="form-control select2 text-light bg-dark" id="sub_page_id"
                                                    name="sub_page_id" required>
                                                    <option value=""> Select sub page</option>
                                                    @foreach ($subpages as $sub)

                                                        <option value="{{ $sub->id }}">{{ $sub->name_kh }}</option>

                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label for="doc_date" class="form-label">Document Date</label>
                                                <input type="text" class="form-control text-light" id="doc_date" name="doc_date"
                                                    placeholder="Enter document doc_date" required>
                                            </div>

                                            <div class="mb-3">
                                                <label for="filepath" class="form-label">File</label>
                                                <input type="file" class="form-control text-light" id="filepath"
                                                    name="filepath" placeholder="Enter document title" required>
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
                                        <th> Title </th>
                                        <th> Sub Page Name </th>
                                        <th> Document Date </th>
                                        <th> File </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td> {{ $item->title }} </td>
                                            <td> {{ $item->subpage?->name_kh }} </td>
                                            <td> {{ $item->doc_date }} </td>
                                            <td> 
                                                @if($item->file_path)
                                                    <a href="{{ asset($item->file_path) }}" target="_blank">View File</a>
                                                @else
                                                    No File Available
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('edit-user')
                                                        <button type="button"
                                                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-center"
                                                            style="margin-right: 8px;" data-bs-toggle="modal"
                                                            data-bs-target="#addDocumentModal-{{ $item->id }}">
                                                            <i class="mdi mdi-border-color"></i>
                                                        </button>
                                                    @endcan
                                                    
                                                    @can('delete-user')
                                                        <a href="{{ route('document.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan

                                                    <div class="modal fade" id="addDocumentModal-{{ $item->id }}" tabindex="-1"
                                                        aria-labelledby="addDocumentModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content bg-dark text-light">
                                                                <!-- Added dark theme classes matching Corona admin style -->
                                                                <form action="{{ route('document.update', $item->id) }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="addDocumentModalLabel">
                                                                            Update
                                                                            New
                                                                            Document
                                                                        </h5>
                                                                        <button type="button" class="btn-close btn-close-white"
                                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                            <label for="title" class="form-label">Title</label>
                                                                            <input type="text" value="{{ $item->title }}"
                                                                                class="form-control text-light" id="title"
                                                                                name="title" placeholder="Enter title" required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="subpage" class="form-label">Sub Page
                                                                                Name</label>
                                                                            <select class="form-control select2 text-light bg-dark"
                                                                                id="update_sub_page_id-{{ $item->id }}" name="sub_page_id" required>
                                                                                <option value=""> Select sub page</option>

                                                                                @foreach ($subpages as $sub)
                                                                                    <option value="{{ $sub->id }}" {{ $sub->id == $item->sub_page_id ? 'selected' : '' }}>
                                                                                        {{ $sub->name_kh }}
                                                                                    </option>
                                                                                @endforeach

                                                                            </select>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="doc_date" class="form-label">Document Date</label>
                                                                            <input type="text" class="form-control text-light" id="doc_date" name="doc_date" value="{{ $item->doc_date }}"
                                                                                placeholder="Enter document doc_date" required>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                            <label for="filepath"
                                                                                class="form-label">File</label>
                                                                            <!-- បង្ហាញ File ចាស់បើសិនជាមាន -->
                                                                            @if($item->file_path)
                                                                                <div class="mb-2">
                                                                                    <span class="text-muted small">Current File: </span>
                                                                                    <a href="{{ asset($item->file_path) }}" target="_blank" class="text-info text-decoration-underline small">
                                                                                        View Existing File
                                                                                    </a>
                                                                                </div>
                                                                            @endif

                                                                            <input type="file" class="form-control text-light"
                                                                                id="filepath" name="filepath"
                                                                                placeholder="Enter document title">
                                                                            <small class="text-muted">Leave blank if you don't want to change the file.</small>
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
                                    បង្ហាញពី {{ $documents->firstItem() }} ដល់ {{ $documents->lastItem() }} នៃទិន្នន័យសរុប {{ $documents->total() }}
                                </div>
                                <div>
                                    {{ $documents->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
@endsection