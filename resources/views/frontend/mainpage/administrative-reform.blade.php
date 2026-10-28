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
                <h1>កំណែទម្រង់រដ្ឋបាល</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">ទំព័រដើម</a></li>
                        <li class="breadcrumb-item active" aria-current="page">កំណែទម្រង់រដ្ឋបាល</li>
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

                <ul class="nav category-tabs mb-4 justify-content-center flex-wrap">
                    <li class="nav-item"><a class="nav-link active" href="#" data-cat="all">ទាំងអស់</a></li>
                    @if(isset($subpages) && count($subpages) > 0)
                        @foreach ($subpages as $sub)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('frontend.administrativeReform', $sub->id) }}"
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

                <div class="row">
                    <div class="col-lg-9 mx-auto">
                        <div class="doc-row" data-cat="royal-decree-law"
                            data-title="សៀវភៅមគ្គុទ្ទេសក៍កម្មវិធីសិក្សាថ្មី ២០២៦-២០២៧">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>សៀវភៅមគ្គុទ្ទេសក៍កម្មវិធីសិក្សាថ្មី ២០២៦-២០២៧</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>2.4 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>១៤ កញ្ញា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ព្រះរាជក្រម</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="royal-decree-law" data-title="ច្បាប់ស្តីពីផ្លូវថ្នល់">
                            <div class="doc-icon doc"><i class="fa-solid fa-file-word"></i></div>
                            <div class="doc-info">
                                <h3>ច្បាប់ស្តីពីផ្លូវថ្នល់</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>5.1 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>១៨ កញ្ញា ១៩៩៩</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ព្រះរាជក្រម</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="royal-decree"
                            data-title="ព្រះរាជក្រឹត្យស្តីពីគោលការណ៍រួមនៃការរៀបចំមុខងារសាធារណៈ">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>ព្រះរាជក្រឹត្យស្តីពីគោលការណ៍រួមនៃការរៀបចំមុខងារសាធារណៈ</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>1.2 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>១០ កញ្ញា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ព្រះរាជក្រឹត្យ</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="sub-decree" data-title="ការផ្ទេរមុខងារក្នុងវិស័យអប់រំយុវជន_និងកីឡា">
                            <div class="doc-icon xls"><i class="fa-solid fa-file-excel"></i></div>
                            <div class="doc-info">
                                <h3>ការផ្ទេរមុខងារក្នុងវិស័យអប់រំយុវជន_និងកីឡា</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>4.9 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២៨ កក្កដា ២០២៣</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>អនុក្រឹត្យ</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="sub-decree" data-title="ប្រាក់ខែរបស់ក្រុមប្រឹក្សាឃុំ">
                            <div class="doc-icon xls"><i class="fa-solid fa-file-excel"></i></div>
                            <div class="doc-info">
                                <h3>ប្រាក់ខែរបស់ក្រុមប្រឹក្សាឃុំ</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>3.9 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>០៩ មីនា ២០១៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>អនុក្រឹត្យ</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="royal-decree"
                            data-title="	ព្រះរាជក្រឹត្យស្តីពីលក្ខន្តិកៈដោយឡែកសម្រាប់បុគ្គលិករដ្ឋបាល">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>ព្រះរាជក្រឹត្យស្តីពីលក្ខន្តិកៈដោយឡែកសម្រាប់បុគ្គលិករដ្ឋបាល</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>980 KB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>០៥ កញ្ញា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ព្រះរាជក្រឹត្យ</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="circular" data-title="គំរូពាក្យស្នើសុំអាហារូបករណ៍និស្សិត">
                            <div class="doc-icon doc"><i class="fa-solid fa-file-word"></i></div>
                            <div class="doc-info">
                                <h3>គំរូពាក្យស្នើសុំអាហារូបករណ៍និស្សិត</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>640 KB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>០១ កញ្ញា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ឯកសារ</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="confirmation" data-title="ការតាំងស៊ប់នៅក្នុងក្របខ័ណ្ឌ">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>ការតាំងស៊ប់នៅក្នុងក្របខ័ណ្ឌ</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>410 KB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២៨ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ការតាំងស៊ប់</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="circular" data-title="របាយការណ៍ថវិកាអប់រំប្រចាំត្រីមាសទី ២">
                            <div class="doc-icon xls"><i class="fa-solid fa-file-excel"></i></div>
                            <div class="doc-info">
                                <h3>របាយការណ៍ថវិកាអប់រំប្រចាំត្រីមាសទី ២</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>2.9 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២៤ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>របាយការណ៍</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="announcement" data-title="បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>1.5 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២០ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>សេចក្តីជូនដំណឹង</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="prakas"
                            data-title="ប្រកាសស្តីពីការដំឡើងថ្នាក់ និងឋានន្តរស័ក្តិមន្ត្រីក្រសួង អយក">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>ប្រកាសស្តីពីការដំឡើងថ្នាក់ និងឋានន្តរស័ក្តិមន្ត្រីក្រសួង អយក</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>1.5 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២០ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>ប្រកាស</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="letter" data-title="បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>1.5 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២០ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>បទបញ្ជា</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                        <div class="doc-row" data-cat="promotion" data-title="បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន">
                            <div class="doc-icon pdf"><i class="fa-solid fa-file-pdf"></i></div>
                            <div class="doc-info">
                                <h3>បទបញ្ជាស្តីពីនីតិវិធីតែងតាំងគ្រូបង្រៀន</h3>
                                <div class="doc-meta">
                                    <span><i class="fa-solid fa-weight-hanging me-1"></i>1.5 MB</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>២០ សីហា ២០២៦</span>
                                    <span><i class="fa-solid fa-tag me-1"></i>បទបញ្ជា</span>
                                </div>
                            </div>
                            <div class="doc-action">
                                <a href="#" class="btn btn-primary-custom btn-sm doc-download-btn"><i
                                        class="fa-solid fa-download me-1"></i>ទាញយក</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection