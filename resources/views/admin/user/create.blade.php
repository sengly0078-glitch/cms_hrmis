@extends('admin.index')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <!-- Create New Gallery Form Section -->
            <div class="col-md-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Create New User</h4>
                        </div>
                        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control text-light" name="name" placeholder="Enter name"
                                        required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control text-light" name="email"
                                        placeholder="Enter email" required>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control text-light" name="password"
                                        placeholder="Enter password" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control text-light" name="mobile"
                                        placeholder="Enter telephone" required>
                                </div>

                            </div>

                            <div class="row">
                                <!-- Type -->
                                <div class="col-md-6 mb-3">
                                    <label for="type" class="form-label">Type</label>
                                    <select class="form-control text-light bg-dark" id="type" name="type" required>
                                        <option value=""> Select Type</option>
                                        <option value="admin">Admin</option>
                                        <option value="user"> User</option>
                                    </select>
                                </div>

                                <!-- Assign Roles -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label d-block">Assign Roles</label>
                                    <div class="p-3 border border-secondary rounded"
                                        style="background-color: rgba(255, 255, 255, 0.02);">
                                        <div class="row">
                                            @foreach ($roles as $ro)
                                                <div class="col-md-4 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="roles[]"
                                                            value="{{ $ro->name }}" id="role_{{ $ro->id }}">
                                                        <label class="form-check-label text-light" for="role_{{ $ro->id }}">
                                                            {{ ucfirst($ro->name) }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Profile</label>
                                <input type="file" class="form-control text-light" id="image" name="image">
                                <!-- ប្រើ Base64 Placeholder ឬ Default Image សម្រាប់ពេល Create ថ្មី -->
                                <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAL0AAACUCAMAAADxqtj8AAAAYFBMVEX///9NTU06OjpQUFBGRkZBQUHu7u6QkJAAAAAwMDCDg4PFxcX8/PxKSkrm5uZlZWUrKytZWVk1NTW6urr29vYRERGamprR0dF0dHTb29uxsbGoqKggICBra2uKiooZGRm8YpafAAAEuklEQVR4nO2bi3aqOhCGyY0KJNwFlGrf/y3PJEgF5dYtBD1r/r1217IV8zH+mZkEcBwUCoVCoVAoFAqFQqFQKBQKhUKhUCj7yl3byldjl45/FNSmxNGHUdei/4qV4vakVPy1Jr3HiE0xb1X6GOiFLQH9irF3TOzTq29H19TEfj0BPTus+HnTOrCV6eMbvbQgTR9vQm9Fq9N/tnOQfrGQviukXy6k7wrpl8syPVR3GZZlKHU/ql+9Juv0wTViLPKzVUazSy+dglPBFfy4rtGVW4598aMYUwT+02qF0WzSS+d8AHSQ5qfF64sii/TAqrHNclQxwqPw5dGsOqekDILeLqjF6zPXKn0mWnjtfXp+2Tp26TlpfG+U1pP05m8zFcEePYBkvANP0vPE59yw34k+FNo0N3jFg8lPck/zo9nNORfambQXd9I5BZnPSXbzfRlDqtQzlymWBmO+kPqsgtjz87lpbbnWZkeotZD1ifou9JbP4Jv0713OmVe8j+8Nl5PRGMyv0kPtOKORhd8nAk7xu5wZzTK9dPK6SpJLnTvOaOzhD4XQFUH9zMxc2x2y/uG6stkpHAm+lBlEHv4xEbmTo73b2sosW06JuCUmep2cuW9HD19IXtHbpQXG6XnUX8770ZsVjNdWBVgHiCnrvxs9BPp0aOsxZFdG+YT17dDLqa+//86mnegoTZzRfsdS7MPFV1Xd1vQ37xDmjZcGO/Ru9bW0la9p/6IjvKLZrrGXVer5y44vlerB65c8Oe0Re1OQYFyWMvJdLzncVZz08dt21Blyz8b0pjeITAb0srmOEU62itnA1Wr2XeSD1t/eOeElNUBKBLPer4+DV9oZietB629MDwnwQptFOBHJ3GqpTPU7n50DPfXxNIS/Gb0ZC0pPdE/fgoVjqc80bGEkdOif6YmeuaFN3zctZEju2ZsRmoy3lVLmX3T8Dg1Gq4GSsZ1zNOgp5b/j60VVeplYkdQ/g1FvlRZWc450Ai56KYSx9DpadEuuRlzTHMv5897bls4JEtG3AizJRf2Mb3p6N9G+mYg+E/z0OG22oTc8ARHPDNCwPyI0VcGfvS2J0Uv+kHg2oodBAsqfARTgPxlAz5DzHLzeSXlqNzZyDsDHAzVfb4ao+LFrkbq9IbOhh3bzcfNwK98HcXezu5XeiyI87q834IsKI8rYZMbRrbKu1/09ko3ow2TA8y2H0JXnbmDohPx0JvDt2QvW++K2oo/G6aFhr9zO9JPyTKfjfj9xlfrdmbsLPaF+dwf2RNXS2yCZ8orOaDvQ6wVHjyERQ23xMD1M+tLZOfaEHQuTKTVHlRK10Dn6SHY4/a7yd6KHBUfW3DboZHQ2WfYOJOJ+sXEvesjdgYEvdRpdHnrTLPn5vrEHq3ClLz+4lWB/8I3BV7/bg7vFHqqWzt2F9yfy25FN0ZJ70hMayeD7T6a/Cbpld3d65lWC/ws9HJmY9mhPeugZ1Ex3MyzV3Ha/b+yJ6Xv/BZ/o7cG9Y/+KzC0mH0svkP5/Rh/fVifexg9aecl29HkZbK0y1xmTfPazD2vT231iKV2P/rOfFvv8J/U++SnJT35C9bOfDkahUCgUCoVCoVAoFAqFQqFQKBQKhVqu/wC5fWP5zokIKwAAAABJRU5ErkJggg=="
                                    id="preview" alt="Image Preview" class="img-fluid rounded mt-2"
                                    style="height: 150px; object-fit: cover;">
                            </div>
                            <div class="modal-footer px-0 pb-0">
                                <a href="{{ route('user.index') }}" class="btn btn-secondary">Back</a>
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
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        }
    </script>
@endsection