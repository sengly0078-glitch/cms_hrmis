@extends('frontend.layout')
@section('content')
  <main>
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
                <!-- Menu ដែលមាន Subpage -->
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
                <!-- Menu ធម្មតាផ្សេងទៀត -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->is('mainpage/' . $main->id) ? 'active' : '' }}"
                    href="{{ route('frontend.mainpage', $main->id) }}">
                    {{ $menuName }}
                  </a>
                </li>
              @endif

            @empty
              <li class="p-2 text-muted small">មិនមានទិន្នន័យ / No Data</li>
            @endforelse
          </ul>
        </div>
      </div>
    </nav>
    <!-- ===================== HERO CAROUSEL ===================== -->
    <section class="hero-carousel">
      <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
          @foreach($slides as $key => $slide)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
              class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
              aria-label="Slide {{ $key + 1 }}">
            </button>
          @endforeach
        </div>

        <!-- Carousel Inner -->
        <div class="carousel-inner">
          @foreach($slides as $key => $slide)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
              <!-- ប្រើ asset() ព្រោះក្នុង DB រក្សាទុកផ្លូវដូចជា frontend/assets/... -->
              <img src="{{ asset('images/sliders/' . $slide->image) }}" alt="{{ $slide->title }}">

              <div class="hero-caption">
                <h2>{{ $slide->title }}</h2>
                <p>{{ $slide->description }}</p>
                <a href="{{ route('frontend.mainpage', ['id' => 2]) }}" class="btn btn-primary-custom">
                  {{$isEnglish ? 'See More' : 'អានបន្ថែម'}} <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>

      </div>
    </section>

    <!-- ===================== QUICK ACCESS ===================== -->
    <section class="quick-access">
      <div class="container">
        <div class="quick-access-wrapper">

          <!-- Loop យកទិន្នន័យពី Database (Main Pages) -->
          @foreach ($mainpages as $main)

            @php
              // កំណត់ការបង្ហាញអត្ថបទទៅតាមភាសាដែលបានជ្រើសរើស (Khmer / English)
              $isEnglish = session('language') == 'english';
              $menuName = $isEnglish ? ($main->name_en ?? $main->name_kh) : $main->name_kh;
            @endphp

            <div class="quick-access-item">
              @if($main->name_kh == 'ទំព័រដើម')
                <a href="{{ route('frontend.index') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'ការិយាល័យ')
                <a href="{{ route('frontend.mainpage', $main->id) }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-building-columns"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                <a href="{{ route('frontend.legalDocument') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-file-lines"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                <a href="{{ route('frontend.administrativeReform') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-calendar-days"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                <a href="{{ route('frontend.publication') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-book-open"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                <a href="{{ route('frontend.infoDocument') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-bullhorn"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @elseif($main->name_kh == 'ទំនាក់ទំនង')
                <a href="{{ route('frontend.connect') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-headset"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>

              @else
                <a href="{{ route('frontend.mainpage', $main->id) }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-folder-open"></i>
                  </div>
                  <span>{{ $menuName }}</span>
                </a>
              @endif
            </div>
          @endforeach

        </div>
      </div>
    </section>

    <!-- ===================== LATEST NEWS ===================== -->
    <section class="section-pad">
      <div class="container">
        <div class="section-head">
          <div>
            <h2 class="section-title">{{$isEnglish ? 'Latest News' : 'ព័ត៌មានថ្មីៗ'}}</h2>
            <p class="section-sub">{{ $isEnglish ? 'The Latest Education News' : 'ព័ត៌មានចុងក្រោយបំផុតពីវិស័យអប់រំ'}}</p>
          </div>
          <a href="{{ route('frontend.mainpage', ['id' => 2]) }}"
            class="link-more">{{$isEnglish ? 'View All' : 'មើលទាំងអស់'}} <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
          @foreach($posts as $post)

            @php
              // កំណត់ឈ្មោះ Subpage ទៅតាមភាសា (បើជាអង់គ្លេស យក name_en បើគ្មានយក name_kh)
              $subPageName = $isEnglish
                ? ($post->subPage->name_en ?? $post->subPage->name_kh ?? 'News')
                : ($post->subPage->name_kh ?? 'ព័ត៌មាន');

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

            <div class="col-md-6 col-lg-4">
              <div class="news-card">
                <div class="news-img">
                  <span class="news-cat">{{ $subPageName }}</span>
                  <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                </div>
                <div class="news-body">
                  <div class="news-date">
                    <span class="text-muted">
                      <i class="mdi mdi-calendar"></i> {{ $khmerDateFormated }}
                    </span>
                  </div>
                  <h3>
                    <a href="{{ route('frontend.details', $post->id) }}">{{ $post->title }}</a>
                  </h3>
                  {{ Str::limit(strip_tags($post->content), 120, '...') }}

                  <a href="{{ route('frontend.details', $post->id) }}" class="link-more mt-auto">
                    {{$isEnglish ? 'See more' : 'អានបន្ថែម'}} <i class="fa-solid fa-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>

    <!-- ===================== FEATURED SCHOOLS ===================== -->
    <section class="section-pad bg-light-custom">
      <div class="container">
        <div class="section-head">
          <div>
            <h2 class="section-title">{{$isEnglish ? 'Organizational Structure' : 'រចនាសម្ព័ន្ធ'}}</h2>
            <p class="section-sub">
              {{$isEnglish ? 'Organizational Structure' : 'នាយកដ្ឋានធនធានមនុស្សនៃក្រសួងអប់រំ យុវជន និងកីឡា'}}
            </p>
          </div>
        </div>

        <div class="row d-flex justify-content-center border p-2 g-4">
          <div class="structure-department d-flex flex-column align-items-center text-center"
            style="max-width: fit-content;">

            <!-- add attribute for open Modal when click on it -->
            <img src="{{ asset('frontend/assets/imagecms/structure.jpg') }}"
              class="img-fluid structure-img py-1 cursor-pointer" alt="រចនាសម្ព័ន្ធ" data-bs-toggle="modal"
              data-bs-target="#imageStructureModal" style="cursor: pointer;" />

            <a href="{{ route('contact.index') }}" class="btn btn-primary mt-1 w-100">
              {{$isEnglish ? 'See more' : 'អានបន្ថែម'}} <i class="fas fa-arrow-right ms-2"></i>
            </a>
          </div>
        </div>

        <!-- Modal for display image full -->
        <div class="modal fade" id="imageStructureModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
              <div class="modal-body p-0 text-center position-relative">
                <!-- (Close Button) -->
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                  data-bs-dismiss="modal" aria-label="Close"></button>
                <!-- full image -->
                <img src="{{ asset('frontend/assets/imagecms/structure.jpg') }}" alt="រចនាសម្ព័ន្ធធំ"
                  class="img-fluid rounded shadow-lg">
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
      </div>
    </section>

    <!-- ===================== STATISTICS ===================== -->
    <section class="stats-section section-pad">
      <div class="container">
        <div class="d-flex flex-nowrap overflow-auto gap-3 py-2">
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-number" data-count="105452">0</div>
            <div class="stat-label">{{$isEnglish ? 'Education Personnel' : 'បុគ្គលិកអប់រំសរុប'}}</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-id-card"></i></div>
            <div class="stat-number" data-count="98200">0</div>
            <div class="stat-label">{{$isEnglish ? 'Civil Servants' : 'មន្ត្រីរាជការក្របខ័ណ្ឌ'}}</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
            <div class="stat-number" data-count="7252">0</div>
            <div class="stat-label">{{$isEnglish ? 'Contractual Staff' : 'មន្ត្រីកិច្ចសន្យា'}}</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
            <div class="stat-number" data-count="15600">0</div>
            <div class="stat-label">{{$isEnglish ? 'Annual Rank Promotion' : 'ដំឡើងឋានន្តរស័ក្តិប្រចាំឆ្នាំ'}}</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div>
            <div class="stat-number" data-count="13500">0</div>
            <div class="stat-label">{{$isEnglish ? 'Institutional Unit' : 'អង្គភាព'}}</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== GALLERY ===================== -->
    <section class="section-pad bg-light-custom">
      <div class="container">
        <div class="section-head">
          <div>
            <h2 class="section-title">{{$isEnglish ? 'Image Gallery' : 'វិចិត្រសាល រូបភាព'}}</h2>
            <p class="section-sub">
              {{$isEnglish ? 'Memorable Moments in Educational Activities' : 'ពេលវេលាល្អៗ​ក្នុងសកម្មភាពអប់រំ'}}
            </p>
          </div>
        </div>
        <div class="row g-3">
          @foreach($galleries as $gallery)
            <div class="col-6 col-md-3">
              <!-- ប្រើ asset($gallery->image) ព្រោះ DB រក្សាទុកផ្លូវរឿងរូបភាព -->
              <div class="gallery-item" data-full="{{ asset('images/galleries/' . $gallery->image) }}">
                <img src="{{ asset('images/galleries/' . $gallery->image) }}" alt="{{ $gallery->title }}">
                <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  </main>
@endsection