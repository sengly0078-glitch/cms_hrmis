@extends('admin.index')
@section('content')

    <!-- Quill CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
    <!-- Quill JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

    <!-- Quill Image Resize Module CDN -->
    <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0.0/image-resize.min.js"></script>

    <div class="content-wrapper">

        <div class="row ">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <!-- Place your Button inside your card header normally -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Create New Post</h4>
                        </div>
                        <form id="postForm" action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="modal-body">
                                <div class="row">

                                    <!-- Main Page Selection -->
                                    <div class="col-md-6 mb-3">
                                        <label for="main_page_id" class="form-label">Main Page Name</label>
                                        <select class="form-control text-light bg-dark" id="main_page_id"
                                            name="main_page_id">
                                            <option value="">Select Main Page</option>
                                            @foreach ($mainpages as $main)
                                                <option value="{{ $main->id }}">{{ $main->name_kh }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- Sub Page Selection (If applicable) -->
                                    <div class="col-md-6 mb-3">
                                        <label for="sub_page_id" class="form-label">Sub Page Name</label>
                                        <select class="form-control text-light bg-dark" id="sub_page_id" name="sub_page_id">
                                            <option selected disabled>Select Sub Page</option>
                                        </select>
                                    </div>
                                </div>


                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control text-light" id="title" name="title"
                                        placeholder="Enter post title" required>
                                </div>

                                <!-- Rich Text Editor Container -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">Content</label>
                                    <!-- Quill Editor Container -->
                                    <div id="editor-container" style="height: 250px;"></div>
                                    <!-- Hidden input to pass Quill HTML data to Laravel controller -->
                                    <input type="hidden" name="content" id="content">
                                </div>

                                <div class="mb-3">
                                    <label for="date" class="form-label">កាលបរិច្ឆេទ</label>
                                    <input type="date" class="form-control text-dark bg-light" id="date" name="date"
                                        style="position: relative; z-index: 999; cursor: pointer;" required>
                                </div>

                                <div class="row d-flex justify-content-between align-items-center">
                                    <!-- Image Upload -->
                                    <div class="col-md-8  mb-3">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-6">
                                                <label for="image" class="form-label">Image</label>
                                                <input type="file" name="image" id="image" class="form-control"
                                                    onchange="previewImage(event)" required>
                                            </div>
                                            <div class="col-md-5 mb-3">
                                                <label for="image" class="form-label">Preview</label>
                                                <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALwAAACUCAMAAAAeaLPCAAAAY1BMVEX///9NTU06OjpGRkZBQUHu7u7y8vJ5eXlUVFSCgoLFxcX8/PxQUFBKSkrW1tY1NTUjIyOLi4tqampbW1svLy+ysrKYmJjg4OCioqLm5uYAAAAbGxspKSlzc3O9vb2oqKgODg7Lk9rjAAAEx0lEQVR4nO2b2ZKqMBBAs4HRbAqo4wzo/P9X3k5Qx4VFSwh6q8/DVDkCObZN0omEEARBEARBEARBEARBEARBEARBkKFRaRKZVA3nni1ZVJbZcPbpzBkeEeNm6VDuIM80jYhmw8krkIdLikhAUyA/TNqoEHnJ6WoehRXlMkR+CP1aXpt8gGs9RG70sPJOcxlejA+RXLthI09r+bHxwpChA6cNNVHkPdIMLa9jyg+c8yj/ICh/BOWfAeWP/O/y/pCttUndoHqx1bjyiiTrKte62mwHaC925LczwQQ3wuWLARqMK59kzkhqqKSc2dcbjCgPRWxV1LM3o7UR25cbjSlPtt8w6zza0/Lr5Qajps2m1Po8P+fm5QajRh7erOW1D/3y5VajRv56XeQn7WpVPTAQxJNXXh56mhOm7LmWeid5RdY/2pxjz3oWGRb9SlHTJin5+YbV5b4zsLZc9zYYVV59FfXtCp+AZUmLvPIX2mWO2z6tuCNsOi+ohK6GGkatH7UaLwP2asO0yHZvJa/S1Q/j0Mcvta0j3HiUIvvSGO1WPVaxq0qym2d5PluQek2t5SgrQq/08/VOka+r+MSvSreZ+3fSHK6iIbmK7trzzWZSKvTvq/JUQrC2uzrwhvJk707dKXVV1zD8ZvIh4cGpHg2gEmJdteebycOdkFbuVDeDPWf79qPjyLd2LPeXUBt39auWEJa06UWK/ONzvoUzl+4axqqk7dg48lY8Ot9OBL/9ObGYTxp5K9mj9rPrpAklNJRozVk3qrwKZQqxXEhBezPHK0DCG0NvYWFAvnccWT64MwHdh8j7Vgvgoy6YkQ0/Qot812g4rrz/YwsRfBwUiT1sJaf0PvCasnnjWDVuzkPcF5wfu2w36zt/znSDu5+u+3WSe8XR5OsJNNnrEPeg5Oats9LwX5iq6Ab3cN+6pnnXmPK+Lg8PCJxwjfGrj4Z7ozDtD13womFmMl7a+N5hXV5EEr59t25vSP3yVnVvLyOmjX95WF7HUhuxb63i56Kpl/z75Gx193DKiGmTrk8V1p+CkPeDVb26dPB1cLs8vMfWt5rjyIf1ogNrcGFsd3vn+buDWNqZNH5plkt7c+pI8sBXk7uhLL+98/wnTTJxf/B12sBYJW8SZyx5sikaMjgoVA0PVq2c7JYPiz2uiiFPyPpb3iZ8+O59l726S5v9t27r4U/u/lT5e4ghb387Ills1OXiAST88rGn6gz1a4Tjy7sOA1McrlY+dn0Jfw4/5b68O585hTwMl5cVutqwvoT/s2ezhEwo74u0q98C98I8Lm/cxXLCBPIeLmzdv0Md7HhfH3+pr7/X5/n8RPKUZ35uAg5p5fQzD8FqU5y/tanktavqoXazlJ1Vwf2ZQp7WACeShwHMVf7LXxSh/3lGHuYFx/nsVJH3zzDD3GT7XNSPsEM905lOHuYmhzDxex5zXEiZTh5CLjJhGoqIXjTjYSliwsiDtegu4dswkmVq4rTxhWLX7KldnurlZtrIv4T2vf2nytOPlnejyNOPlvcP/9vRt0uVdoTn5+ttF8lidJKwc2HgbRcxN7wMvmck4lYjY7QYSp588iYv8tnb6z56Y+Nnbyn95M28CIIgCIIgCIIgCIIgCIIgCIIgZ/4Byr9wOJ7t8lEAAAAASUVORK5CYII="
                                                    id="preview" alt="Image Preview" class="img-fluid"
                                                    style="height: 150px; object-fit: cover;">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-4 mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-control text-light bg-dark" id="status" name="status" required>
                                            <option value="1" selected>Active</option>
                                            <option value="2">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('post.index') }}" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var quill = new Quill('#editor-container', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'image'],
                    ['clean']
                ],
                imageResize: {
                    displaySize: true
                }
            }
        });

        // 🟢 បន្ថែមមុខងារ Preview Image ត្រង់នេះដើម្បីកុំឱ្យ Error ពេលប្តូររូបភាព
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function () {
                var output = document.getElementById('preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Copy ទិន្នន័យពី Quill ដាក់ចូល Hidden Input ពេល Submit Form
        var createForm = document.getElementById('postForm');
        if (createForm) {
            createForm.addEventListener('submit', function () {
                var contentInput = document.getElementById('content');
                if (contentInput) {
                    contentInput.value = quill.root.innerHTML;
                }
            });
        }
    </script>

@endsection