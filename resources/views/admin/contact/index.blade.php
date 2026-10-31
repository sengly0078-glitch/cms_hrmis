@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <!-- Table Section (Full Width col-md-12) -->
            <div class="col-md-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Contact Messages List</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th> No </th>
                                        <th> Name </th>
                                        <th> Email </th>
                                        <th> Message </th>
                                        <th> Status </th>
                                        <th class="text-center"> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contacts as $item)
                                        <tr>
                                            <td scope="row"> {{ $loop->iteration }} </td>
                                            <td> {{ $item->name }} </td>
                                            <td> {{ $item->email }} </td>
                                            <td> {{ Str::limit($item->message, 40) }} </td>
                                            <td>
                                                @if($item->status == 'unread')
                                                    <span class="badge badge-outline-danger">Unread</span>
                                                @else
                                                    <span class="badge badge-outline-success">Read</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <!-- View Button -->
                                                    @can('view-user')
                                                        <a href="{{ route('contact.show', $item->id) }}"
                                                            class="btn btn-sm btn-primary d-flex align-items-center justify-content-center"
                                                            style="width: 32px; height: 32px; padding: 0; margin-right: 8px;"
                                                            title="View Message">
                                                            <i class="mdi mdi-eye"></i>
                                                        </a>
                                                    @endcan
                                                    <!-- Delete Button -->
                                                    @can('delete-user')
                                                        <a href="{{ route('contact.delete', $item->id) }}" id="delete"
                                                            class="btn btn-sm btn-danger d-flex align-items-center justify-content-center"
                                                            style="width: 32px; height: 32px; padding: 0;" title="Delete">
                                                            <i class="mdi mdi-delete"></i>
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="badge badge-outline-warning">No Data Found</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    បង្ហាញពី {{ $contacts->firstItem() }} ដល់ {{ $contacts->lastItem() }} នៃទិន្នន័យសរុប
                                    {{ $contacts->total() }}
                                </div>
                                <div>
                                    {{ $contacts->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection