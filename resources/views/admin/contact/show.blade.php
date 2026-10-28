@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">View Contact Message</h4>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Sender Name:</label>
                            <p class="text-light fs-6">{{ $contact->name }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Email Address:</label>
                            <p class="text-light fs-6">{{ $contact->email }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted">Message Content:</label>
                            <div class="p-3 bg-dark border border-secondary rounded text-white" style="min-height: 120px;">
                                {{ $contact->message }}
                            </div>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('contact.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection