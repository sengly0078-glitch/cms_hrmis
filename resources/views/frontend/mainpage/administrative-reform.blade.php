@extends('frontend.layout')
@section('content')
    <main>
        <!-- Navbar ត្រូវបានបន្ថែមទីនេះ ដើម្បីឱ្យវាបង្ហាញចេញមក -->
        <nav class="navbar navbar-expand-lg main-navbar">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav d-flex align-items-center">

                        @forelse($mainpages as $main)

                            @php
                                // កំណត់ការបង្ហាញអត្ថបទទៅតាមភាសាដែលបានជ្រើសរើស (Khmer / English)
                                $isEnglish = session('language') == 'english';
                                $menuName = $isEnglish ? ($main->name_en ?? $main->name_kh) : $main->name_kh;
                              @endphp

                            @if($main->name_kh == 'ទំព័រដើម')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.index') ? 'active' : '' }}"
                                        href="{{ route('frontend.index') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ការិយាល័យ')
                                <li class="nav-item m-1">
                                    <!-- ឆែក routeIs ឬ request()->is ដើម្បីឱ្យវា active ពេលស្ថិតក្នុងទំព័រ office ឬ mainpage/subpage របស់វា -->
                                    <a class="nav-link px-3 rounded-pill {{ (request()->routeIs('frontend.mainpage') || request()->routeIs('frontend.subpage') || request()->is('office*')) ? 'active' : '' }}"
                                        href="{{ route('frontend.mainpage', $main->id) }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.legalDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.legalDocument') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.administrativeReform') ? 'active' : '' }}"
                                        href="{{ route('frontend.administrativeReform') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.publication') ? 'active' : '' }}"
                                        href="{{ route('frontend.publication') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.infoDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.infoDocument') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ទំនាក់ទំនង')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.connect') ? 'active' : '' }}"
                                        href="{{ route('frontend.connect') }}">
                                        {{ $menuName }}
                                    </a>
                                </li>

                            @elseif(isset($main->subpages) && $main->subpages->count() > 0)
                                <li class="nav-item dropdown m-1">
                                    <a class="nav-link dropdown-toggle px-3 rounded-pill {{ (request()->is('mainpage/' . $main->id) || (isset($sub) && $sub->main_page_id == $main->id)) ? 'active' : '' }}"
                                        href="#" id="navbarDropdown{{ $main->id }}" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        {{ $menuName }}
                                    </a>
                                    <ul class="dropdown-menu shadow border-0 rounded-3"
                                        aria-labelledby="navbarDropdown{{ $main->id }}">
                                        @foreach($main->subpages as $sub)

                                            @php
                                                $subName = $isEnglish ? ($sub->name_en ?? $sub->name_kh ?? $sub->title) : ($sub->name_kh ?? $sub->title);
                                              @endphp

                                            <li>
                                                <a class="dropdown-item py-2 px-3" href="{{ route('frontend.subpage', $sub->id) }}">
                                                    {{ $subName }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                            @else
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->is('mainpage/' . $main->id) ? 'active' : '' }}"
                                        href="{{ route('frontend.mainpage', $main->id) }}">
                                        {{ $menuName }}
                                    </a>
                                </li>
                            @endif

                        @empty
                            <li class="p-2 text-muted small">មិនមានទិន្នន័យ</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </nav>

        <section class="page-banner">
            <div class="container">
                <h1>{{ $isEnglish ? 'Administrative Reform' : 'កំណែទម្រង់រដ្ឋបាល' }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a
                                href="{{ route('frontend.index') }}">{{$isEnglish ? 'Home' : 'ទំព័រដើម'}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$isEnglish ? 'Administrative Reform' : 'កំណែទម្រង់រដ្ឋបាល' }}</li>
                    </ol>
                </nav>
            </div>
        </section>
        <section class="section-pad">
            <div class="container">

                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white"><i
                                    class="fa-solid fa-magnifying-glass text-primary-custom"></i></span>
                            <input type="text" class="form-control" id="docSearchInput"
                                placeholder="{{ $isEnglish ? 'Search Document' : 'ស្វែងរកលិខិត និងឯកសារ...' }}">
                        </div>
                    </div>
                </div>

                <ul class="nav category-tabs mb-4 justify-content-center flex-wrap">

                    <!-- ប៊ូតុង ទាំងអស់ (All) -->
                    <li class="nav-item m-1">
                        <a class="nav-link px-3 rounded-pill {{ empty($selectedSubId) ? 'active' : '' }}"
                            href="{{ route('frontend.legalDocument') }}">
                            {{ $isEnglish ? 'All' : 'ទាំងអស់' }}
                        </a>
                    </li>

                    @if(isset($subpages) && count($subpages) > 0)
                        @foreach ($subpages as $sub)
                            @php
                                // កំណត់ការបង្ហាញឈ្មោះ Subpage ទៅតាមភាសា
                                $subName = $isEnglish ? ($sub->name_en ?? $sub->name_kh ?? $sub->title) : ($sub->name_kh ?? $sub->title);
                            @endphp

                            <li class="nav-item m-1">
                                <!-- បញ្ជូន $sub->id ទៅក្នុង Route សម្រាប់ Filter -->
                                <a class="nav-link px-3 rounded-pill {{ (isset($selectedSubId) && $selectedSubId == $sub->id) ? 'active' : '' }}"
                                    href="{{ route('frontend.legalDocument', ['id' => $sub->id]) }}">
                                    {{ $subName }}
                                    <span class="badge bg-secondary ms-1">{{ $sub->documents_count ?? 0 }}</span>
                                </a>
                            </li>
                        @endforeach

                        @else
                            <li class="nav-item m-1">
                                <a class="nav-link px-3 rounded-pill" href="#">{{ $isEnglish ? 'No data' : 'មិនមានទិន្នន័យ' }}</a>
                            </li>
                    @endif
                </ul>

                <div class="row">
                    <div class="col-lg-9 mx-auto">

                        @forelse($documents as $doc)
                            @php
                                // ទាញយក (Extension) ពី file_path មកពិនិត្យ
                                $extension = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));

                                // កំណត់ Class និង Icon ទៅតាមប្រភេទဖိုင်
                                $iconClass = 'fa-file-pdf';
                                $iconType = 'pdf'; // សម្រាប់ CSS class (pdf, doc, xls)

                                if (in_array($extension, ['doc', 'docx'])) {
                                    $iconClass = 'fa-file-word';
                                    $iconType = 'doc';
                                } elseif (in_array($extension, ['xls', 'xlsx', 'csv'])) {
                                    $iconClass = 'fa-file-excel';
                                    $iconType = 'xls';
                                }
                              @endphp

                            <div class="doc-row mb-3" data-cat="document" data-title="{{ $doc->title }}">

                                <!-- Dynamic Icon & Class -->
                                <div class="doc-icon {{ $iconType }}">
                                    <i class="fa-solid {{ $iconClass }}"></i>
                                </div>

                                <div class="doc-info">
                                    <h3>{{ $doc->title }}</h3>
                                    <div class="doc-meta">
                                        <!-- display sort of Extension as Uppercase -->
                                        <span><i class="fa-solid fa-weight-hanging me-1"></i>{{ strtoupper($extension) }}</span>
                                        <span><i
                                                class="fa-regular fa-calendar me-1"></i>{{ $doc->created_at ? $doc->created_at->format('d M Y') : '' }}</span>
                                        <span><i class="fa-solid fa-tag me-1"></i>ឯកសារផ្លូវការ</span>
                                    </div>
                                </div>

                                <div class="doc-action">
                                    <!-- btn take file from Storage -->
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                        class="btn btn-primary-custom btn-sm doc-download-btn">
                                        <i class="fa-solid fa-download me-1"></i>ទាញយក
                                    </a>
                                </div>

                            </div>

                        @empty
                            <!-- display when no data on Database -->
                            <div class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted">{{$isEnglish ? 'There are no official documents available yet.' : 'ពុំទាន់មានឯកសារផ្លូវការនៅឡើយទេ'}}</h5>
                                    <p class="text-muted small">{{$isEnglish ? 'Please check again at a later time.' :' សូមត្រឡប់មកពិនិត្យមើលជាថ្មីម្ដងទៀតពេលក្រោយ។'}}</p>
                                </div>
                            </div>
                        @endforelse

                        <div class="d-flex justify-content-center mt-4">
                            {{ $documents->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById('docSearchInput');

        if (searchInput) {
            searchInput.addEventListener('keyup', function () {
                let filter = this.value.toLowerCase().trim();
                let docRows = document.querySelectorAll('.doc-row');

                docRows.forEach(row => {
                    let title = row.getAttribute('data-title').toLowerCase();

                    // បើអក្សរដែលវាយមានក្នុង title ឱ្យបង្ហាញ ផ្ទុយមកុីលាក់
                    if (title.includes(filter)) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            });
        }
    });
</script>