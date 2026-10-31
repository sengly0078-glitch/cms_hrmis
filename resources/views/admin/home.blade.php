@extends('admin.index')
@section('content')
    <div class="content-wrapper">

        <!-- 1. Banner Announcement (ផ្លាស់ប្តូរពី Upgrade PRO ມາជាសេចក្តីប្រកាស ឬព័ត៌មានផ្ទៃក្នុង) -->
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card corona-gradient-card">
                    <div class="card-body py-0 px-0 px-sm-3">
                        <div class="row align-items-center">
                            <div class="col-4 col-sm-3 col-xl-2">
                                <img src="{{ asset('backend/assets/images/dashboard/Group126@2x.png') }}"
                                    class="gradient-corona-img img-fluid" alt="">
                            </div>
                            <div class="col-5 col-sm-7 col-xl-8 p-0">
                                <h4 class="mb-1 mb-sm-0">ប្រព័ន្ធគ្រប់គ្រងឯកសារ និងការិយាល័យ</h4>
                                <p class="mb-0 font-weight-normal d-none d-sm-block">
                                    សូមស្វាគមន៍មកកាន់ប្រព័ន្ធគ្រប់គ្រងទិន្នន័យ និងឯកសារផ្លូវការរបស់រដ្ឋបាលការិយាល័យ។
                                </p>
                            </div>
                            <div class="col-3 col-sm-2 col-xl-2 pl-0 text-center">
                                <span>
                                    <a href="{{ route('document.index') }}"
                                        class="btn btn-outline-light btn-rounded get-started-btn">គ្រប់គ្រងឯកសារ</a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Quick Overview Boxes (Revenue/Sales/Purchase ➔ Office Metrics) -->
        <div class="row">
            <!-- 1. Total Documents -->
            <div class="col-sm-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Documents</h5>
                        <div class="row">
                            <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                <div class="d-flex align-items-center align-self-start">
                                    <h3 class="mb-0">{{ $totalDocs ?? 0 }}</h3>
                                    <!-- បង្ហាញភាគរយពិតប្រាកដ និងប្តូរពណ៌ស្វ័យប្រវត្តិ (បើសិនជាជាប់ដក (-) ឱ្យចេញពណ៌ក្រហម) -->
                                    <p
                                        class="ml-2 mb-0 font-weight-medium {{ ($percentChange ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $percentFormatted ?? '+0%' }}
                                    </p>
                                </div>
                                <h6 class="text-muted font-weight-normal mt-2">ឯកសារសរុបក្នុងប្រព័ន្ធ</h6>
                            </div>
                            <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right my-auto">
                                <div class="icon icon-box-success ml-auto d-inline-flex">
                                    <span class="mdi mdi-file-document icon-item"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Total Sub-Pages -->
            <div class="col-sm-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Sub-Pages</h5>
                        <div class="row">
                            <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                <div class="d-flex align-items-center align-self-start">
                                    <h3 class="mb-0">{{ $activeSubPages ?? 0 }}</h3>
                                    <p class="text-success ml-2 mb-0 font-weight-medium">
                                        Active
                                    </p>
                                </div>
                                <h6 class="text-muted font-weight-normal mt-2">Sub page សរុបក្នុងប្រព័ន្ធ</h6>
                            </div>
                            <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right my-auto">
                                <div class="icon icon-box-danger ml-auto d-inline-flex">
                                    <span class="mdi mdi-file-tree icon-item"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Total Users & Today Uploads -->
            <div class="col-sm-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <div class="row">
                            <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                <div class="d-flex align-items-center align-self-start">
                                    <h3 class="mb-0">{{ $totalUsers ?? 0 }}</h3>
                                    <p class="text-success ml-2 mb-0 font-weight-medium">Online</p>
                                </div>
                                <h6 class="text-muted font-weight-normal mt-2">អ្នកប្រើប្រាស់សរុប</h6>
                            </div>
                            <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right my-auto">
                                <div class="icon icon-box-warning ml-auto d-inline-flex">
                                    <span class="mdi mdi-account-group icon-item"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Recent Uploads & Active Sub-Pages -->
        <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Document Types Chart</h4>

                        <!-- Canvas សម្រាប់បង្ហាញ Pie Chart -->
                        <div style="position: relative; height:250px; width:100%">
                            <canvas id="documentPieChart"></canvas>
                        </div>

                        <!-- Summary Cards ខាងក្រោម -->
                        <div class="bg-gray-dark d-flex justify-content-between py-2 px-3 rounded mt-3">
                            <span class="text-muted">PDF:</span>
                            <span class="font-weight-bold text-primary">{{ $pdfCount }}</span>
                        </div>
                        <div class="bg-gray-dark d-flex justify-content-between py-2 px-3 rounded mt-2">
                            <span class="text-muted">Word:</span>
                            <span class="font-weight-bold text-info">{{ $wordCount }}</span>
                        </div>
                        <div class="bg-gray-dark d-flex justify-content-between py-2 px-3 rounded mt-2">
                            <span class="text-muted">Excel:</span>
                            <span class="font-weight-bold text-success">{{ $excelCount }}</span>
                        </div>
                        <div class="bg-gray-dark d-flex justify-content-between py-2 px-3 rounded mt-2">
                            <span class="text-muted">Images (JPG/PNG):</span>
                            <span class="font-weight-bold text-warning">{{ $imageCount }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- បញ្ជីឯកសារទើប Upload ថ្មីៗ (Recent Documents) -->
            <div class="col-md-8 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row justify-content-between">
                            <h4 class="card-title mb-1">Recent Uploaded Documents</h4>
                            <p class="text-muted mb-1">Latest system updates</p>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="preview-list">

                                    @forelse($recentDocuments as $key => $doc)
                                        @php
                                            // កំណត់ Icon និង Background ទៅតាមប្រភេទ File Extension
                                            $extension = pathinfo($doc->file_path, PATHINFO_EXTENSION);
                                            $icon = 'mdi-file-document';
                                            $bgClass = 'bg-primary';

                                            if (in_array($extension, ['pdf'])) {
                                                $icon = 'mdi-file-pdf';
                                                $bgClass = 'bg-primary';
                                            } elseif (in_array($extension, ['xls', 'xlsx'])) {
                                                $icon = 'mdi-file-excel';
                                                $bgClass = 'bg-success';
                                            } elseif (in_array($extension, ['doc', 'docx'])) {
                                                $icon = 'mdi-file-word';
                                                $bgClass = 'bg-info';
                                            } elseif (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                                                $icon = 'mdi-image';
                                                $bgClass = 'bg-warning';
                                            }
                                        @endphp

                                        <div class="preview-item {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <div class="preview-thumbnail">
                                                <div class="preview-icon {{ $bgClass }}">
                                                    <i class="mdi {{ $icon }}"></i>
                                                </div>
                                            </div>
                                            <div class="preview-item-content d-sm-flex flex-grow">
                                                <div class="flex-grow">
                                                    <h6 class="preview-subject">{{ $doc->title }}</h6>
                                                    <p class="text-muted mb-0">Uploaded by {{ $doc->user->name ?? 'Admin' }}</p>
                                                </div>
                                                <div class="mr-auto text-sm-right pt-2 pt-sm-0">
                                                    <!-- បង្ហាញខុសត្រូវពេលវេលាបង្កើត (Time ago) -->
                                                    <p class="text-muted">{{ $doc->created_at->diffForHumans() }}</p>
                                                    <p class="text-muted mb-0 text-uppercase">{{ $extension }} File</p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-3 text-muted">
                                            មិនទាន់មានឯកសារត្រូវបាន Upload នៅឡើយទេ។
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var ctx = document.getElementById('documentPieChart').getContext('2d');
            var documentPieChart = new Chart(ctx, {
                type: 'pie', // ប្តូរពី doughnut មកជា pie
                data: {
                    labels: ['PDF', 'Word', 'Excel', 'Images'],
                    datasets: [{
                        data: [
                            {{ $pdfCount }},
                            {{ $wordCount }},
                            {{ $excelCount }},
                            {{ $imageCount }}
                        ],
                        backgroundColor: [
                            '#f01d2e', //  (PDF)
                            '#198ae3', // (Word)
                            '#00d25b', // (Excel)
                            '#ffab00'  // (Images)
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom', // ដាក់ឈ្មោះប្រភេទហ្វាលនៅខាងក្រោមដូចក្នុងរូប
                            labels: {
                                color: '#ffffff',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection