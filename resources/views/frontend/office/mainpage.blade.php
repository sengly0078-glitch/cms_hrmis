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
          <h1>{{$isEnglish ? 'Office' : 'ការិយាល័យ'}}</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a
                  href="{{ route('frontend.index') }}">{{$isEnglish ? 'Home' : 'ទំព័រដើម' }}</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{$isEnglish ? 'Office' : 'ការិយាល័យ' }}</li>
            </ol>
          </nav>
        </div>
        <div class="col-md-6">
          <div class="banner-search ms-auto" style="max-width: 400px;">
            <div class="input-group">
              <input type="text" class="form-control" id="newsSearchInput"
                placeholder="{{$isEnglish ? 'Search here...' : 'វាយពាក្យស្វែងរក...'}}">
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
        <aside class="col-lg-3">
          <div class="sidebar-box">
            <h4>
              <i class="fa-solid fa-layer-group text-primary"></i>
              {{$isEnglish ? 'Type of office' : 'ប្រភេទការិយាល័យ'}}
            </h4>
            <ul class="sidebar-cat-list">
              @forelse ($subpages as $subItem)

                @php
                  // កែសម្រួលពី $sub មកជា $subItem វិញ ដើម្បីឱ្យត្រូវគ្នាពេល loop
                  $isEnglish = session('language') == 'english';
                  $subName = $isEnglish ? ($subItem->name_en ?? $subItem->name_kh ?? $subItem->title) : ($subItem->name_kh ?? $subItem->title);
                @endphp

                <li>
                  <a href="{{ route('frontend.subpage', $subItem->id) }}"
                    class="{{ (isset($sub) && $sub->id == $subItem->id) ? 'active' : '' }}">
                    <span>
                      <i class="fa-solid fa-briefcase me-2"></i>{{ $subName }}
                    </span>
                    <span class="badge rounded-pill">{{ $subItem->posts_count ?? 0 }}</span>
                  </a>
                </li>

              @empty
                <li class="p-2 text-muted small">{{ session('language') == 'english' ? 'No data' : 'មិនមានទិន្នន័យ' }}</li>
              @endforelse
            </ul>
          </div>
        </aside>

        <!-- NEWS LIST -->
        <div class="col-lg-9">
          <div class="section-head mb-4">
            <div>
              <h2 class="section-title fw-bold" id="current-office-title">
                {{ $isEnglish ? 'Office' : 'ការិយាល័យ'}} <span
                  class="text-primary">{{$isEnglish ? 'All' : 'ទាំងអស់'}}</span>
              </h2>
              <p class="section-sub text-muted">
                {{$isEnglish ? 'Total' : 'សរុប'}} <span id="office-count"
                  class="fw-bold text-primary">{{ $posts->total() }}</span> {{$isEnglish ? 'News' : 'ព័ត៌មាន'}}
              </p>
            </div>
          </div>

          <!-- Grid Posts Loop -->
          <div id="news-grid-container" class="news-grid mb-4">
            @forelse($posts as $post)

              @php
                // កំណត់ឈ្មោះ Subpage ទៅតាមភាសា
                $subPageName = $isEnglish
                  ? ($post->subPage->name_en ?? $post->subPage->name_kh ?? 'News')
                  : ($post->subPage->name_kh ?? 'ព័ត៌មាន');

                // កាលបរិច្ឆេទភាសាខ្មែរ
                $postDate = \Carbon\Carbon::parse($post->date ?? $post->created_at);
                $daysOfWeek = [
                  'Sunday' => 'អាទិត្យ',
                  'Monday' => 'ចន្ទ',
                  'Tuesday' => 'អង្គារ',
                  'Wednesday' => 'ពុធ',
                  'Thursday' => 'ព្រហស្បតិ៍',
                  'Friday' => 'សុក្រ',
                  'Saturday' => 'សៅរ៍'
                ];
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
                $arabic = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '2026'];
                $khmer = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩', '២០២៦'];

                $dayName = $daysOfWeek[$postDate->format('l')] ?? '';
                $dayNum = str_replace($arabic, $khmer, $postDate->format('j'));
                $monthName = $monthsOfYear[$postDate->format('F')] ?? '';
                $yearNum = str_replace($arabic, $khmer, $postDate->format('Y'));

                $khmerDateFormated = "ថ្ងៃ{$dayName} ទី{$dayNum} {$monthName} ឆ្នាំ{$yearNum}";
              @endphp

              <!-- 🟢 ១. បន្ថែម d-flex flex-column h-100 ទីនេះ ដើម្បីឱ្យកាតមានកម្ពស់ពេញស្មើគ្នា -->
              <div class="news-card news-list-item mb-4 d-flex flex-column h-100 shadow-sm rounded bg-white">
                <div class="card-image-wrapper">
                  <span class="card-tag" style="background-color: #0284c7;">
                    {{ $subPageName }}
                  </span>

                  @if(!empty($post->image))
                    <img src="{{ asset('storage/' . $post->image) }}" alt="រូបភាពព័ត៌មាន"
                      style="height: 200px; object-fit: cover; width: 100%;">
                  @else
                    <img src="{{ asset('frontend/assets/imagecms/picture/pic6.jpg') }}" alt="រូបភាពព័ត៌មាន"
                      style="height: 200px; object-fit: cover; width: 100%;">
                  @endif
                </div>

                <!-- 🟢 ២. បន្ថែម d-flex flex-column flex-grow-1 ទីនេះ -->
                <div class="card-body-content p-3 d-flex flex-column flex-grow-1">
                  <div class="card-meta text-muted small mb-2">
                    <i class="fa-regular fa-calendar"></i>
                    {{ $khmerDateFormated }}
                  </div>

                  <div class="card-title-text fw-bold mb-2">
                    <a href="{{ route('frontend.details', $post->id) }}" class="text-decoration-none text-dark">
                      {{ $post->title ?? $post->name }}
                    </a>
                  </div>

                  <div class="card-desc text-muted small mb-3">
                    {{ Str::limit(strip_tags($post->content ?? $post->description), 100) }}
                  </div>

                  <div class="mt-auto">
                    <a href="{{ route('frontend.details', $post->id) }}" class="read-more-link d-inline-block">
                      {{$isEnglish ? 'See more' : 'អានបន្ថែម'}} &rarr;
                    </a>
                  </div>
                </div>
              </div>
            @empty
              <div class="text-center py-5 w-100" style="grid-column: 1 / -1;">
                <i class="fa-regular fa-folder-open fa-3x text-muted mb-3"></i>
                <h4>{{$isEnglish ? 'Not Information or Office' : 'គ្មានព័ត៌មាន ឬការិយាល័យឡើយ'}}</h4>
                <p class="text-muted">
                  {{$isEnglish ? 'There is no data available in the category you selected.' : 'ពុំមានទិន្នន័យបង្ហាញនៅក្នុងប្រភេទដែលអ្នកបានជ្រើសរើសនេះទេ។'}}
                </p>
              </div>
            @endforelse
          </div>

          <!-- Pagination -->
          @if ($posts->hasPages())
            <div class="mt-4">
              {{ $posts->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>

    </div>
    </div>
    </div>
  </section>
  </main>
@endsection