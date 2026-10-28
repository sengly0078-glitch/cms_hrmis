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
            <li class="nav-item m-1">
              <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.index') ? 'active' : '' }}"
                href="{{ route('frontend.index') }}">
                ទំព័រដើម
              </a>
            </li>

            @forelse($mainpages as $main)

              @if($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                <!-- បើជា "លិខិតបទដ្ឋានគតិយុត្ត" ឱ្យទៅកាន់ Route ដាច់ដោយឡែក -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.legalDocument') ? 'active' : '' }}"
                    href="{{ route('frontend.legalDocument') }}">
                    {{ $main->name_kh }}
                  </a>
                </li>
              @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                <!-- បើជា "កំណែទម្រង់រដ្ឋបាល" ឱ្យទៅកាន់ Route ដាច់ដោយឡែក -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.administrativeReform') ? 'active' : '' }}"
                    href="{{ route('frontend.administrativeReform') }}">
                    {{ $main->name_kh }}
                  </a>
                </li>
              @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                <!-- បើជា "ការបោះពុម្ពផ្សាយ" ឱ្យទៅកាន់ Route ដាច់ដោយឡែក -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.publication') ? 'active' : '' }}"
                    href="{{ route('frontend.publication') }}">
                    {{ $main->name_kh }}
                  </a>
                </li>
              @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                <!-- បើជា "ព័ត៌មាន និងឯកសារ" ឱ្យទៅកាន់ Route ដាច់ដោយឡែក -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.infoDocument') ? 'active' : '' }}"
                    href="{{ route('frontend.infoDocument') }}">
                    {{ $main->name_kh }}
                  </a>
                </li>

              @elseif($main->name_kh == 'ទំនាក់ទំនង')
                <!-- បើជា "ទំនាក់ទំនង" ឱ្យទៅកាន់ Route ដាច់ដោយឡែក -->
                <li class="nav-item m-1">
                  <a class="nav-link px-3 rounded-pill {{ request()->routeIs('frontend.connect') ? 'active' : '' }}"
                    href="{{ route('frontend.connect') }}">
                    {{ $main->name_kh }}
                  </a>
                </li>

              @elseif(isset($main->subpages) && $main->subpages->count() > 0)
                <!-- Menu ដែលមាន Subpage (ដូចជា ការិយាល័យ) -->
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
                <!-- Menu ធម្មតាផ្សេងទៀត -->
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
              <img src="{{ asset($slide->image) }}" alt="{{ $slide->title }}">

              <div class="hero-caption">
                <h2>{{ $slide->title }}</h2>
                <p>{{ $slide->description }}</p>
                <a href="{{ route('frontend.mainpage', ['id' => 2]) }}" class="btn btn-primary-custom">
                  អានបន្ថែម <i class="fa-solid fa-arrow-right ms-1"></i>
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
      <div class="container-fluid px-4">
        <div class="quick-access-wrapper">

          <!-- ទំព័រដើម -->
          <div class="quick-access-item">
            <a href="{{ route('frontend.index') }}" class="quick-card">
              <div class="icon-circle">
                <i class="fa-solid fa-newspaper"></i>
              </div>
              <span>ទំព័រដើម</span>
            </a>
          </div>

          <!-- Loop យកទិន្នន័យពី Database -->
          @foreach ($mainpages as $main)
            <div class="quick-access-item">
              @if($main->name_kh == 'លិខិតបទដ្ឋានគតិយុត្ត')
                <!-- បើជា "លិខិតបទដ្ឋានគតិយុត្ត" ឱ្យវាទៅកាន់ Route ដាច់ដោយឡែក -->
                <a href="{{ route('frontend.legalDocument') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
                </a>
              @elseif($main->name_kh == 'កំណែទម្រង់រដ្ឋបាល')
                <!-- បើជា "កំណែទម្រង់រដ្ឋបាល" ឱ្យវាទៅកាន់ Route ដាច់ដោយឡែក -->
                <a href="{{ route('frontend.administrativeReform') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
                </a>
              @elseif($main->name_kh == 'ការបោះពុម្ពផ្សាយ')
                <!-- បើជា "ការបោះពុម្ពផ្សាយ" ឱ្យវាទៅកាន់ Route ដាច់ដោយឡែក -->
                <a href="{{ route('frontend.publication') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
                </a>
              @elseif($main->name_kh == 'ព័ត៌មាន និងឯកសារ')
                <!-- បើជា "ព័ត៌មាន និងឯកសារ" ឱ្យវាទៅកាន់ Route ដាច់ដោយឡែក -->
                <a href="{{ route('frontend.infoDocument') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
                </a>
              @elseif($main->name_kh == 'ទំនាក់ទំនង')
                <!-- បើជា "ទំនាក់ទំនង" ឱ្យវាទៅកាន់ Route ដាច់ដោយឡែក -->
                <a href="{{ route('frontend.connect') }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
                </a>
              @else
                <!-- កាតផ្សេងៗ (ដូចជា ការិយាល័យ) -->
                <a href="{{ route('frontend.mainpage', $main->id) }}" class="quick-card">
                  <div class="icon-circle">
                    <i class="fa-solid fa-newspaper"></i>
                  </div>
                  <span>{{ $main->name_kh }}</span>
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
            <h2 class="section-title">ព័ត៌មានថ្មីៗ</h2>
            <p class="section-sub">ព័ត៌មានចុងក្រោយបំផុតពីវិស័យអប់រំ</p>
          </div>
          <a href="{{ route('frontend.mainpage', ['id' => 2]) }}" class="link-more">មើលទាំងអស់ <i
              class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
          @foreach($posts as $post)
            <div class="col-md-6 col-lg-4">
              <div class="news-card">
                <div class="news-img">
                  <span class="news-cat">បុគ្គលិកអប់រំ</span>
                  <img src="{{ asset('storage/' . $post->image) }}"
                    alt="{{ $post->title }}">
                </div>
                <div class="news-body">
                  <div class="news-date">
                    <i class="fa-regular fa-calendar"></i> {{ $post->created_at ? $post->created_at->format('d M Y') : '' }}
                  </div>
                  <h3>
                    <a href="{{ route('frontend.details', $post->id) }}">{{ $post->title }}</a>
                  </h3>
                  <p>{{ Str::limit($post->content, 120) }}</p>

                  <a href="{{ route('frontend.details', $post->id) }}" class="link-more mt-auto">
                    អានបន្ថែម <i class="fa-solid fa-arrow-right"></i>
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
            <h2 class="section-title">រចនាសម្ព័ន្ធ</h2>
            <p class="section-sub">នាយកដ្ឋានអប់រំធនធានមនុស្សនៃក្រសួងអប់រំ យុវជន និងកីឡា</p>
          </div>
        </div>

        <div class="row d-flex justify-content-center border p-2 g-4">
          <div class="structure-department d-flex flex-column align-items-center text-center"
            style="max-width: fit-content;">

            <!-- add attribute for open Modal when click on it -->
            <img src="{{ asset('frontend/assets/imagecms/structure.jpg') }}"
              class="img-fluid structure-img py-1 cursor-pointer" alt="រចនាសម្ព័ន្ធ" data-bs-toggle="modal"
              data-bs-target="#imageStructureModal" style="cursor: pointer;" />

            <a href="contact.html" class="btn btn-primary mt-1 w-100">
              See More <i class="fas fa-arrow-right ms-2"></i>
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
            <div class="stat-label">បុគ្គលិកអប់រំសរុប</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-id-card"></i></div>
            <div class="stat-number" data-count="98200">0</div>
            <div class="stat-label">មន្ត្រីរាជការក្របខ័ណ្ឌ</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
            <div class="stat-number" data-count="7252">0</div>
            <div class="stat-label">មន្ត្រីកិច្ចសន្យា</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
            <div class="stat-number" data-count="15600">0</div>
            <div class="stat-label">ដំឡើងឋានន្តរស័ក្តិប្រចាំឆ្នាំ</div>
          </div>
          <div class="stat-item flex-fill text-center min-w-150">
            <div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div>
            <div class="stat-number" data-count="13500">0</div>
            <div class="stat-label">អង្គភាព</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== GALLERY ===================== -->
    <section class="section-pad bg-light-custom">
      <div class="container">
        <div class="section-head">
          <div>
            <h2 class="section-title">វិចិត្រសាល រូបភាព</h2>
            <p class="section-sub">ពេលវេលាល្អៗ​ក្នុងសកម្មភាពអប់រំ</p>
          </div>
        </div>
        <div class="row g-3">
          @foreach($galleries as $gallery)
            <div class="col-6 col-md-3">
              <!-- ប្រើ asset($gallery->image) ព្រោះ DB រក្សាទុកផ្លូវរឿងរូបភាព -->
              <div class="gallery-item" data-full="{{ asset($gallery->image) }}">
                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title ?? 'រូបភាពសកម្មភាព' }}">
                <div class="gallery-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  </main>
@endsection