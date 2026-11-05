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
                    href="#" id="navbarDropdown{{ $main->id }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $menuName }}
                  </a>
                  <ul class="dropdown-menu shadow border-0 rounded-3" aria-labelledby="navbarDropdown{{ $main->id }}">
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
              <li class="p-2 text-muted small">{{$isEnglish ? 'Not Found Data' : 'មិនមានទិន្នន័យ'}}</li>
            @endforelse
          </ul>
        </div>
      </div>
    </nav>
    @php
      $subPageName = $isEnglish
        ? ($post->subPage->name_en ?? $post->subPage->name_kh ?? 'News Details')
        : ($post->subPage->name_kh ?? 'ព័ត៌មានលម្អិត');

      $postDate = \Carbon\Carbon::parse($posts->date ?? $posts->created_at);
      $daysOfWeek = [
        'Sunday' => 'អាទិត្យ',
        'Monday' => 'ចន្ទ',
        'Tuesday' => 'អង្គារ',
        'Wednesday' => 'ពុធ',
        'Thursday' => 'ព្រហស្បតិ៍',
        'Friday' => 'សុក្រ',
        'Saturday' => 'សៅរ៍'
      ];

      // បម្លែងខែជាភាសាខ្មែរ
      $monthsOfYear = [
        'January' => 'ខែមករា',
        'February' => 'ខែកុម្ភៈ',
        'March' => 'ខែមីនា',
        'April' => 'ខែមេសា',
        'May' => 'ខែឧសភា',
        'June' => 'ខែមិថុនា',
        'July' => 'ខែកក្កដា',
        'August' => 'ខែសីហា',
        'September' => 'ខែកញ្ញា',
        'October' => 'ខែតុលា',
        'November' => 'ខែវិច្ឆិកា',
        'December' => 'ខែធ្នូ'
      ];

      #ខអារ៉ាប់ជាលេខខ្មែរ
      $arabic = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '2026'];
      $khmer = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩', '២០២៦'];

      $dayName = $daysOfWeek[$postDate->format('l')] ?? '';
      $dayNum = str_replace($arabic, $khmer, $postDate->format('j'));
      $monthName = $monthsOfYear[$postDate->format('F')] ?? '';
      $yearNum = str_replace($arabic, $khmer, $postDate->format('Y'));

      $khmerDateFormated = "ថ្ងៃ{$dayName} ទី{$dayNum} {$monthName} ឆ្នាំ{$yearNum}";
    @endphp
    <section class="page-banner">
      <div class="container">
        <h1>{{$isEnglish ? 'View Details' : 'ព័ត៌មានលម្អិត'}}</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">{{$isEnglish ? 'Home' : 'ទំព័រដើម'}}</a>
            </li>
            <li class="breadcrumb-item"><a
                href="{{ route('frontend.mainpage', ['id' => 2]) }}">{{$isEnglish ? 'News' : 'ព័ត៌មាន'}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $subPageName }}</li>
          </ol>
        </nav>
      </div>
    </section>

    <div class="container py-5">
      <div class="row g-4">

        <!-- ================= NEWS DETAIL ================= -->
        <div class="col-lg-8">
          <!-- Category -->
          <span class="news-category">
            {{ $isEnglish ? 'News' : 'ព័ត៌មាន' }}
          </span>

          <article class="news-detail">
            <!-- Image -->
            <img src="{{ asset('storage/' . $posts->image) }}" class="news-image img-fluid rounded-4 shadow-sm mb-4"
              alt="{{ $posts->title }}">

            <div class="p-4 p-lg-5">
              <!-- Title -->
              <h1 class="news-title mb-3">
                {{ $posts->title }}
              </h1>

              <!-- Meta -->
              <div class="news-meta d-flex flex-wrap gap-4 mb-4">
                <span class="text-muted">
                  <i class="mdi mdi-calendar"></i> {{ $khmerDateFormated }}
                </span>
                <span>
                  <i class="fa-regular fa-eye me-2 text-primary"></i>
                  {{ $posts->views ?? 0 }} {{ $isEnglish ? 'views' : 'នាក់បានមើល' }}
                </span>
              </div>

              <hr>

              <!-- Content -->
              <div class="news-content mt-4">
                {!! $posts->content !!}
              </div>

              <!-- Share -->
              <div class="border-top pt-4 mt-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                  <strong class="text-dark">
                    {{ $isEnglish ? 'Share' : 'ចែករំលែកព័ត៌មាន' }}
                  </strong>
                  <div>
                    <a href="#" class="share-btn bg-primary text-white">
                      <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="share-btn bg-info text-white">
                      <i class="fa-brands fa-telegram"></i>
                    </a>
                    <a href="#" class="share-btn bg-dark text-white">
                      <i class="fa-brands fa-x-twitter"></i>
                    </a>
                  </div>
                </div>
              </div>

            </div>
          </article>
        </div>

        <!-- ================= SIDEBAR ================= -->
        <div class="col-lg-4">
          <div class="sticky-lg-top" style="top:20px;">

            <!-- 1. POPULAR POSTS (ព័ត៌មានពេញនិយម - ដាក់ពីលើគេ ឬក្រោម Recent) -->
            @if(isset($posts_popular) && count($posts_popular) > 0)
              <div class="mb-5">
                <h4 class="sidebar-title mb-4">
                  <i class="fa-solid fa-fire text-danger me-2"></i>
                  {{ $isEnglish ? 'Popular News' : 'ព័ត៌មានពេញនិយម' }}
                </h4>

                @foreach($posts_popular as $pop)
                  <a href="{{ route('frontend.details', $pop->id) }}" class="text-decoration-none">
                    <div class="related-card mb-3">
                      <div class="row g-0">
                        <div class="col-5">
                          <img src="{{ asset('storage/' . $pop->image) }}" class="img-fluid rounded" alt="{{ $pop->title }}"
                            style="height: 70px; object-fit: cover; width: 100%;">
                        </div>
                        <div class="col-7">
                          <div class="px-3 py-1">
                            <div class="small text-danger mb-1">
                              <i class="fa-regular fa-eye me-1"></i> {{ $pop->views ?? 0 }} {{ $isEnglish ? 'views' : 'ដង' }}
                            </div>
                            <div class="related-title text-dark fw-semibold" style="font-size: 0.9rem;">
                              {{ Str::limit($pop->title, 50) }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </a>
                @endforeach
              </div>
            @endif

            <!-- 2. RECENT POSTS (ព័ត៌មានថ្មីៗ) -->
            <h4 class="sidebar-title mb-4">
              {{ $isEnglish ? 'Latest News' : 'ព័ត៌មានថ្មីៗ' }}
            </h4>

            @foreach($recentPosts as $recent)
              <a href="{{ route('frontend.details', $recent->id) }}" class="text-decoration-none">
                <div class="related-card mb-3">
                  <div class="row g-0">
                    <div class="col-5">
                      <img src="{{ asset('storage/' . $recent->image) }}" class="img-fluid rounded"
                        alt="{{ $recent->title }}" style="height: 70px; object-fit: cover; width: 100%;">
                    </div>
                    <div class="col-7">
                      <div class="px-3 py-1">
                        <div class="small text-secondary mb-1">
                          <i class="fa-regular fa-calendar me-1"></i>
                          {{ $recent->created_at ? $recent->created_at->format('d M Y') : '' }}
                        </div>
                        <div class="related-title text-dark" style="font-size: 0.9rem;">
                          {{ Str::limit($recent->title, 50) }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            @endforeach

          </div>
        </div>

      </div>
    </div>
  </main>
@endsection