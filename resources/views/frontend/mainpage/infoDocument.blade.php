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

                        <li class="nav-item m-1">
                            <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.index') ? 'active' : '' }}"
                                href="{{ route('frontend.index') }}">
                                ទំព័រដើម
                            </a>
                        </li>

                        @forelse($mainpages as $main)

                            @if($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.legalDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.legalDocument') }}">
                                        {{ $main->name_kh }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.administrativeReform') ? 'active' : '' }}"
                                        href="{{ route('frontend.administrativeReform') }}">
                                        {{ $main->name_kh }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.publication') ? 'active' : '' }}"
                                        href="{{ route('frontend.publication') }}">
                                        {{ $main->name_kh }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.infoDocument') ? 'active' : '' }}"
                                        href="{{ route('frontend.infoDocument') }}">
                                        {{ $main->name_kh }}
                                    </a>
                                </li>

                            @elseif($main->name_kh == 'ទំនាក់ទំនង')
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.connect') ? 'active' : '' }}"
                                        href="{{ route('frontend.connect') }}">
                                        {{ $main->name_kh }}
                                    </a>
                                </li>

                            @elseif(isset($main->subpages) && $main->subpages->count() > 0)
                                <li class="nav-item dropdown m-1">
                                    <a class="nav-link dropdown-toggle px-3 rounded-pill {{ (request()->is('mainpage/' . $main->id) || (isset($sub) && $sub->main_page_id == $main->id)) ? 'active' : '' }}"
                                        href="#" id="navbarDropdown{{ $main->id }}" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        {{ $main->name_kh }}
                                    </a>
                                    <ul class="dropdown-menu shadow border-0 rounded-3"
                                        aria-labelledby="navbarDropdown{{ $main->id }}">
                                        @foreach($main->subpages as $sub)
                                            <li>
                                                <a class="dropdown-item py-2 px-3" href="{{ route('frontend.subpage', $sub->id) }}">
                                                    {{ $sub->name_kh ?? $sub->title }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                            @else
                                <li class="nav-item m-1">
                                    <a class="nav-link px-3 rounded-pill {{ request()->is('mainpage/' . $main->id) ? 'active' : '' }}"
                                        href="{{ route('frontend.mainpage', $main->id) }}">
                                        {{ $main->name_kh }}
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
                <h1>ព័ត៌មាន និងឯកសារ</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">ទំព័រដើម</a></li>
                        <li class="breadcrumb-item active" aria-current="page">ព័ត៌មាន និងឯកសារ</li>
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
                                placeholder="ស្វែងរកឯកសារ និងលិខិត...">
                        </div>
                    </div>
                </div>

                <!-- Categories Tabs -->
                <ul class="nav category-tabs mb-5 justify-content-center flex-wrap" id="pubTabs">
                    <li class="nav-item"><button class="nav-link active" data-filter="all">ទាំងអស់</button></li>
                    @if(isset($subpages) && count($subpages) > 0)
                        @foreach ($subpages as $sub)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('frontend.infoDocument', $sub->id) }}"
                                    data-cat="{{ $sub->slug ?? '' }}">
                                    {{ $sub->name_kh ?? '' }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="#">No data</a>
                        </li>
                    @endif
                </ul>

                <!-- Grid Items (Publications List) -->
                <div class="row g-4" id="publicationList">

                    <!-- Item 1: ទស្សនាវដ្ដី -->
                    <div class="col-md-6 col-lg-4 pub-item" data-cat="magazine"
                        data-title="ទស្សនាវដ្ដីអប់រំ និងការអភិវឌ្ឍធនធានមនុស្ស លេខ ២៦">
                        <div class="publication-card">
                            <div class="publication-cover">
                                <span class="publication-badge bg-primary">
                                    <i class="fa-solid fa-book-open me-1"></i> ទស្សនាវដ្ដី
                                </span>
                                <img src="{{ asset('frontend/assets/imagecms/picture/pic1.jpg') }}" alt="">
                            </div>
                            <div class="publication-body">
                                <h3 class="publication-title">ទស្សនាវដ្ដីអប់រំ និងការអភិវឌ្ឍធនធានមនុស្ស លេខ ២៦</h3>
                                <p class="publication-desc">ព័ត៌មាន
                                    និងអត្ថបទស្រាវជ្រាវថ្មីៗអំពីការធ្វើទំនើបកម្មប្រព័ន្ធគ្រប់គ្រងមន្ត្រីរាជការ
                                    និងវិស័យអប់រំ។</p>
                                <div class="publication-meta">
                                    <span class="pub-date"><i class="fa-regular fa-calendar me-1"></i>២៥ កញ្ញា ២០២៦</span>
                                    <a href="#" class="btn btn-primary-custom btn-sm rounded-pill"><i
                                            class="fa-solid fa-download me-1"></i>ទាញយក PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: របាយការណ៍ប្រចាំឆ្នាំ -->
                    <div class="col-md-6 col-lg-4 pub-item" data-cat="annual-report"
                        data-title="របាយការណ៍បូកសរុបលទ្ធផលការងារប្រចាំឆ្នាំ ២០២៥-២០២៦">
                        <div class="publication-card">
                            <div class="publication-cover">
                                <span class="publication-badge bg-success">
                                    <i class="fa-solid fa-chart-pie me-1"></i> របាយការណ៍
                                </span>
                                <img src="{{ asset('frontend/assets/imagecms/picture/pic2.jpg') }}" alt="">
                            </div>
                            <div class="publication-body">
                                <h3 class="publication-title">របាយការណ៍បូកសរុបលទ្ធផលការងារប្រចាំឆ្នាំ ២០២៥-២០២៦</h3>
                                <p class="publication-desc">សេចក្តីសង្ខេបអំពីសមិទ្ធផលការងារគ្រប់គ្រងបុគ្គលិក
                                    និងការបណ្តុះបណ្តាលធនធានមនុស្សប្រចាំឆ្នាំ។</p>
                                <div class="publication-meta">
                                    <span class="pub-date"><i class="fa-regular fa-calendar me-1"></i>១០ សីហា ២០២៦</span>
                                    <a href="#" class="btn btn-primary-custom btn-sm rounded-pill"><i
                                            class="fa-solid fa-download me-1"></i>ទាញយក PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: សៀវភៅណែនាំ -->
                    <div class="col-md-6 col-lg-4 pub-item" data-cat="guidebook"
                        data-title="សៀវភៅមគ្គុទ្ទេសក៍ស្តីពីការប្រើប្រាស់ប្រព័ន្ធ HRMIS">
                        <div class="publication-card">
                            <div class="publication-cover">
                                <span class="publication-badge bg-warning text-dark">
                                    <i class="fa-solid fa-file-lines me-1"></i> សៀវភៅណែនាំ
                                </span>
                                <img src="{{ asset('frontend/assets/imagecms/picture/pic3.jpg') }}" alt="">
                            </div>
                            <div class="publication-body">
                                <h3 class="publication-title">សៀវភៅមគ្គុទ្ទេសក៍ស្តីពីការប្រើប្រាស់ប្រព័ន្ធ HRMIS</h3>
                                <p class="publication-desc">
                                    ការណែនាំលម្អិតអំពីជំហាននៃការធ្វើបច្ចុប្បន្នភាពទិន្នន័យផ្ទាល់ខ្លួន
                                    និងការគ្រប់គ្រងសំណើផ្សេងៗ។</p>
                                <div class="publication-meta">
                                    <span class="pub-date"><i class="fa-regular fa-calendar me-1"></i>០១ កក្កដា ២០២៦</span>
                                    <a href="#" class="btn btn-primary-custom btn-sm rounded-pill"><i
                                            class="fa-solid fa-download me-1"></i>ទាញយក PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: ឯកសារស្រាវជ្រាវ -->
                    <div class="col-md-6 col-lg-4 pub-item" data-cat="research"
                        data-title="ការសិក្សាស្រាវជ្រាវអំពីតម្រូវការបណ្តុះបណ្តាលមន្ត្រីរាជការ">
                        <div class="publication-card">
                            <div class="publication-cover">
                                <span class="publication-badge bg-info text-dark">
                                    <i class="fa-solid fa-graduation-cap me-1"></i> ឯកសារស្រាវជ្រាវ
                                </span>
                                <img src="{{ asset('frontend/assets/imagecms/picture/pic4.jpg') }}" alt="">
                            </div>
                            <div class="publication-body">
                                <h3 class="publication-title">ការសិក្សាស្រាវជ្រាវអំពីតម្រូវការបណ្តុះបណ្តាលមន្ត្រីរាជការ</h3>
                                <p class="publication-desc">របាយការណ៍វិភាគលើការលើកកម្ពស់សមត្ថភាព
                                    និងជំនាញឌីជីថលរបស់មន្ត្រីរាជការស៊ីវិល។
                                </p>
                                <div class="publication-meta">
                                    <span class="pub-date"><i class="fa-regular fa-calendar me-1"></i>១៥ មិថុនា ២០២៦</span>
                                    <a href="#" class="btn btn-primary-custom btn-sm rounded-pill"><i
                                            class="fa-solid fa-download me-1"></i>ទាញយក PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection