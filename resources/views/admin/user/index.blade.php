@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <!-- Table Section -->
            <div class="col-md-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">User List</h4>
                            @can('edit-user')
                                <a href="{{ route('user.create') }}" class="btn btn-primary">Add New User</a>
                            @endcan
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Profile</th>
                                        <th> Name </th>
                                        <th> Email </th>
                                        <th> Moblie </th>
                                        <th> Type </th>
                                        <th> Role </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td>
                                                <img src="{{ asset($item->image) }}" class="rounded"
                                                    style="width: 70px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td> {{ $item->name }} </td>
                                            <td> {{ $item->email }} </td>
                                            <td> {{ $item->mobile }} </td>
                                            <td>
                                                @if ($item->type == 'admin')
                                                    <span class="badge rounded-pill badge-outline-danger">Admin</span>
                                                @elseif($item->type == 'user')
                                                    <span class="badge rounded-pill badge-outline-success">User</span>
                                                @else
                                                    <span class="badge rounded-pill badge-outline-secondary">{{ $item->type }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->roles->isNotEmpty())
                                                    @foreach ($item->roles as $userRole)
                                                        <div class="badge badge-outline-success">{{ $userRole->name }}</div>
                                                    @endforeach
                                                @else
                                                    <div class="badge badge-outline-warning">No Role</div>
                                                @endif
                                            </td>
                                            <td>
                                                @can('edit-user')
                                                    <a href="{{ route('user.edit', $item->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="mdi mdi-border-color"></i>
                                                    </a>
                                                @endcan
                                                @can('delete-user')
                                                    <a href="{{ route('user.delete', $item->id) }}" id="delete"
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
                                    បង្ហាញពី {{ $users->firstItem() }} ដល់ {{ $users->lastItem() }} នៃទិន្នន័យសរុប {{ $users->total() }}
                                </div>
                                <div>
                                    {{ $users->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection