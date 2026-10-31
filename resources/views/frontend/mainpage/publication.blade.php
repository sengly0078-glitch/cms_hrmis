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
                            <li class="p-2 text-muted small">{{$isEnglish ? 'No Data' : 'មិនមានទិន្នន័យ'}}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </nav>
        <section class="page-banner">
            <div class="container">
                <h1>{{$isEnglish ? 'Publication' : 'ការបោះពុម្ពផ្សាយ'}}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">{{$isEnglish ? 'Home' : 'ទំព័រដើម'}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{$isEnglish ? 'Publication' : 'ការបោះពុម្ពផ្សាយ'}}</li>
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
                                placeholder="{{ $isEnglish ? 'Search Document' : 'ស្វែងរកលិខិត និងឯកសារ...'}}">
                        </div>
                    </div>
                </div>

                <!-- Categories Tabs -->
                <ul class="nav category-tabs mb-5 justify-content-center flex-wrap" id="pubTabs">

                    <!-- ប៊ូតុង ទាំងអស់ (All) -->
                    <li class="nav-item m-1">
                        <a class="nav-link px-3 rounded-pill {{ empty($selectedSubId) ? 'active' : '' }}"
                            href="{{ route('frontend.publication') }}">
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
                                <a class="nav-link px-3 rounded-pill {{ (isset($selectedSubId) && $selectedSubId == $sub->id) ? 'active' : '' }}"
                                    href="{{ route('frontend.publication', ['id' => $sub->id]) }}">
                                    {{ $subName }}
                                </a>
                            </li>
                        @endforeach

                    @else
                        <li class="nav-item m-1">
                            <a class="nav-link px-3 rounded-pill" href="#">{{ $isEnglish ? 'No data' : 'មិនមានទិន្នន័យ' }}</a>
                        </li>

                    @endif
                </ul>

                <!-- Grid Items (Publications List) -->
                <div class="row g-4" id="publicationList">
                    @forelse($documents as $doc)
                        @php
                            $extension = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));
                        @endphp
                        <div class="col-md-6 col-lg-4 pub-item" data-title="{{ $doc->title }}">
                            <div class="publication-card">
                                <div class="publication-cover">
                                    <span class="publication-badge bg-primary">
                                        <i class="fa-solid fa-book-open me-1"></i> {{ $doc->subpage?->name_kh ?? 'ឯកសារ' }}
                                    </span>
                                    <img src="{{ asset('frontend/assets/imagecms/picture/pic1.jpg') }}" alt="">
                                </div>
                                <div class="publication-body">
                                    <h3 class="publication-title">{{ $doc->title }}</h3>
                                    <p class="publication-desc">
                                        {{ Str::limit(strip_tags($doc->description ?? 'ព័ត៌មាន និងឯកសារពាក់ព័ន្ធនឹងការបោះពុម្ពផ្សាយ។'), 100) }}
                                    </p>
                                    <div class="publication-meta">
                                        <span class="pub-date">
                                            <i class="fa-regular fa-calendar me-1"></i>
                                            {{ $doc->created_at ? $doc->created_at->format('d M Y') : '' }}
                                        </span>
                                        @if($doc->file_path)
                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                                class="btn btn-primary-custom btn-sm rounded-pill">
                                                <i class="fa-solid fa-download me-1"></i>ទាញយក PDF
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 w-100">
                            <i class="fa-regular fa-folder-open fa-3x text-muted mb-3"></i>
                            <h4>{{$isEnglish ? 'There are no official documents available yet.' : 'ពុំទាន់មានឯកសារផ្លូវការនៅឡើយទេ'}}</h4>
                            <p class="text-muted">{{$isEnglish ? 'Please check again at a later time.' :' សូមត្រឡប់មកពិនិត្យមើលជាថ្មីម្ដងទៀតពេលក្រោយ។'}}</p>
                        </div>
                    @endforelse

                    <div class="d-flex justify-content-center mt-4">
                        {{ $documents->links() }}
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