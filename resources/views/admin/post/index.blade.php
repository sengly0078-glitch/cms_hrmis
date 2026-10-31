@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Post List</h4>
                            <a href="{{ route('post.create') }}" class="btn btn-primary">Add New Post</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Image </th>
                                        <th> Main Page Name </th>
                                        <th> Sub Page Name </th>
                                        <th> Title </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($posts as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td>
                                                @if($item->image)
                                                    <img src="{{ asset('storage/' . $item->image) }}" class="rounded"
                                                        style="width: 70px; height: 70px; object-fit: cover;">
                                                @else
                                                    No Image
                                                @endif
                                            </td>
                                            <td> {{ $item->mainpage?->name_kh }} </td>
                                            <td> {{ $item->subpage?->name_kh }} </td>
                                            <td> {{ $item->title }} </td>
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
                                                        <a href="{{ route('post.edit', $item->id) }}" style="margin-right: 8px;"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="mdi mdi-border-color"></i>
                                                        </a>
                                                    @endcan

                                                    @can('delete-user')
                                                        <a href="{{ route('post.delete', $item->id) }}" id="delete"
                                                            class="btn btn-danger btn-sm d-flex align-items-center justify-content-center">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan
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
                                    បង្ហាញពី {{ $posts->firstItem() }} ដល់ {{ $posts->lastItem() }} នៃទិន្នន័យសរុប
                                    {{ $posts->total() }}
                                </div>
                                <div>
                                    {{ $posts->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection