@extends('frontend.layout')
@section('content')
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
      <div class="row align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
          <h1>ការិយាល័យ</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}">ទំព័រដើម</a></li>
              <li class="breadcrumb-item active" aria-current="page">ការិយាល័យ</li>
            </ol>
          </nav>
        </div>
        <div class="col-md-6">
          <div class="banner-search ms-auto" style="max-width: 400px;">
            <div class="input-group">
              <input type="text" class="form-control" id="newsSearchInput" placeholder="វាយពាក្យគន្លឹះស្វែងរក...">
              <button class="btn btn-primary" type="button">
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ===================== QUICK ACCESS ===================== -->
  <section class="section-pad">
    <div class="container">
      <div class="row g-4">
        <!-- SIDEBAR -->
        <aside class="col-lg-3">
          <div class="sidebar-box">
            <h4>
              <i class="fa-solid fa-layer-group text-primary"></i>
              ប្រភេទការិយាល័យ
            </h4>
            <ul class="sidebar-cat-list">
              @forelse ($subpages as $sub)
                <li>
                  <a href="{{ route('frontend.subpage', $sub->id) }}"
                    class="{{ (isset($main) && $main->id == $sub->id) ? 'active' : '' }}">
                    <span>
                      <i class="fa-solid fa-briefcase me-2"></i>{{ $sub->name_kh }}
                    </span>
                    <span class="badge rounded-pill">8</span>
                  </a>
                </li>
              @empty
                <li class="p-2 text-muted small">Not Data Found</li>
              @endforelse
            </ul>
          </div>
        </aside>

        <!-- NEWS LIST -->
        <div class="col-lg-9">
          <div class="section-head mb-4">
            <div>
              <h2 class="section-title fw-bold" id="current-office-title">
                ការិយាល័យ <span id="sub-office-title"></span>
              </h2>
              <p class="section-sub text-muted">
                សរុប <span id="office-count" class="fw-bold text-primary">{{ isset($posts) ? count($posts) : 0 }}</span>
                ការិយាល័យ
              </p>
            </div>
          </div>

          <!-- Dynamic Items Grid -->
          <div id="news-grid-container" class="news-grid">
            @foreach($posts as $post)
              <div class="news-card news-list-item mb-4">
                <div class="card-image-wrapper">
                  <span class="card-tag" style="background-color: #0284c7;">
                    {{ $post->mainPage->title ?? 'ព័ត៌មាន' }}
                  </span>
                  <!-- រូបភាព -->
                  <img src=" {{ asset('storage/' . $post->image) }}"
                    alt="{{ $post->title }}" class="img-fluid">
                </div>

                <div class="card-body-content p-3">
                  <div class="card-meta text-muted small mb-2">
                    <i class="fa-regular fa-calendar"></i>
                    {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                  </div>

                  <div class="card-title-text fw-bold mb-2">
                    <a href="{{ route('frontend.details', $post->id) }}" class="text-decoration-none text-dark">
                      {{ $post->title }}
                    </a>
                  </div>

                  <!-- 👉 strip_tags ដើម្បីលុប HTML Tags ចេញ និងបង្ហាញអត្ថបទខ្លី -->
                  <div class="card-desc text-muted small">
                    {{ Str::limit(strip_tags($post->content), 100) }}
                  </div>

                  <a href="{{ route('frontend.details', $post->id) }}" class="read-more-link d-inline-block mt-2">
                    អានបន្ថែម &rarr;
                  </a>
                </div>
              </div>
            @endforeach
          </div>

          <!-- Pagination -->
          <nav aria-label="News pagination">
            <ul class="pagination custom-pagination">
              <li class="page-item disabled"><a class="page-link" href="#">មុន</a></li>
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item"><a class="page-link" href="#">4</a></li>
              <li class="page-item"><a class="page-link" href="#">5</a></li>
              <li class="page-item"><a class="page-link" href="#">បន្ទាប់</a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
    <!-- Empty State Container (Displayed when filtered count is 0) -->
    <div id="empty-state" class="empty-state d-none">
      <i class="fa-regular fa-folder-open"></i>
      <h4>គ្មានព័ត៌មាន ឬការិយាល័យឡើយ</h4>
      <p class="text-muted">ពុំមានទិន្នន័យបង្ហាញនៅក្នុងប្រភេទដែលអ្នកបានជ្រើសរើសនេះទេ។</p>
    </div>
    </div>
    </div>
    </div>
  </section>
  </main>
@endsection