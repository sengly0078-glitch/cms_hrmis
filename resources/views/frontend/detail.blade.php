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
                    href="#" id="navbarDropdown{{ $main->id }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ $main->name_kh }}
                  </a>
                  <ul class="dropdown-menu shadow border-0 rounded-3" aria-labelledby="navbarDropdown{{ $main->id }}">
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
        <h1>ព័ត៌មានលម្អិត</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">ទំព័រដើម</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.mainpage',['id' => 2]) }}">ព័ត៌មាន</a></li>
            <li class="breadcrumb-item active" aria-current="page">គ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ</li>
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
            ព័ត៌មាន
          </span>

          <article class="news-detail">
            <!-- Image -->
            <img src="{{ asset('storage/' . $posts->image) }}"
              class="news-image img-fluid rounded-4 shadow-sm mb-4" alt="{{ $posts->title }}">

            <div class="p-4 p-lg-5">
              <!-- Title -->
              <h1 class="news-title mb-3">
                {{ $posts->title }}
              </h1>

              <!-- Meta -->
              <div class="news-meta d-flex flex-wrap gap-4 mb-4">
                <span>
                  <i class="fa-regular fa-calendar me-2 text-primary"></i>
                  {{ $posts->created_at ? $posts->created_at->format('d M Y') : '' }}
                </span>
                <span>
                  <i class="fa-regular fa-eye me-2 text-primary"></i>
                  ១២៥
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
                    ចែករំលែកព័ត៌មាន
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
            <h4 class="sidebar-title mb-4">
              ព័ត៌មានថ្មីៗ
            </h4>

            @foreach($recentPosts as $recent)
              <a href="{{ route('frontend.details', $recent->id) }}" class="text-decoration-none">
                <div class="related-card mb-3">
                  <div class="row g-0">
                    <div class="col-5">
                      <img src="{{ asset($recent->image ?? 'frontend/assets/imagecms/picture/pic6.jpg') }}"
                        class="img-fluid rounded" alt="{{ $recent->title }}">
                    </div>
                    <div class="col-7">
                      <div class="p-3">
                        <div class="small text-secondary mb-1">
                          <i class="fa-regular fa-calendar me-1"></i>
                          {{ $recent->created_at ? $recent->created_at->format('d M Y') : '' }}
                        </div>
                        <div class="related-title text-dark">
                          {{ Str::limit($recent->title, 60) }}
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