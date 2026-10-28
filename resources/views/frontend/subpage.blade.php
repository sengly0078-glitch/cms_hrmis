@extends('frontend.layout')
@section('content')
  <section class="page-banner">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
          <h1>ការិយាល័យ</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">ទំព័រដើម</a></li>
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
              <!-- title: «ការិយាល័យ» is bold font and «ឈ្មោះការិយាល័យ» is blue font -->
              <h2 class="section-title fw-bold" id="current-office-title">
                ការិយាល័យ <span id="sub-office-title"></span>
              </h2>
              <!-- lowcase: «សរុបមាន X ការិយាល័យ» -->
              <p class="section-sub text-muted">
                សរុប <span id="office-count" class="fw-bold text-primary">0</span> ការិយាល័យ
              </p>
            </div>
          </div>

          <!-- Dynamic Items Grid -->
          <div id="news-grid-container" class="news-grid">
            <!-- Card 1: ការអភិវឌ្ឍ -->
            <div class="news-card news-list-item" data-cat="human">
              <div class="card-image-wrapper">
                <span class="card-tag" style="background-color: #0284c7;">ការអភិវឌ្ឍ</span>
                <img src="{{ asset('frontend/assets/imagecms/picture/pic6.jpg') }}" alt="រូបភាពព័ត៌មាន">
              </div>
              <div class="card-body-content">
                <div class="card-meta">
                  <i class="fa-regular fa-calendar"></i> ០៨ មិថុនា ២០២៦
                </div>
                <div class="card-title-text">
                  សិក្ខាសាលាពិគ្រោះយោបល់
                </div>
                <div class="card-desc">
                  ស្តីពី «ការពិនិត្យឡើងវិញលើសេចក្តីណែនាំប្រតិបត្តិក្របខ័ណ្ឌអាជីពគ្រូបង្រៀន
                  និងសេចក្តីព្រាងសេចក្តីណែនាំស្តីពីការអនុវត្តកិច្ចព្រមព្រៀងការងារ
                  ដើម្បីគាំទ្ររបាយការណ៍តម្លៃការងារផ្នែកលើបដិរុប»
                </div>
                <a href="news-detail.html" class="read-more-link">អានបន្ថែម &rarr;</a>
              </div>
            </div>
            <div class="news-card news-list-item" data-cat="announce">
              <div class="card-image-wrapper">
                <span class="card-tag" style="background-color: #0284c7;">បុគ្គលិក</span>
                <img src="{{ asset('frontend/assets/imagecms/picture/pic5.jpg') }}" alt="រូបភាពព័ត៌មាន">
              </div>
              <div class="card-body-content">
                <div class="card-meta">
                  <i class="fa-regular fa-calendar"></i> ០៨ មិថុនា ២០២៦
                </div>
                <div class="card-title-text">
                  សិក្ខាសាលាពិគ្រោះយោបល់
                </div>
                <div class="card-desc">
                  ស្តីពី «ការពិនិត្យឡើងវិញលើសេចក្តីណែនាំប្រតិបត្តិក្របខ័ណ្ឌអាជីពគ្រូបង្រៀន
                  និងសេចក្តីព្រាងសេចក្តីណែនាំស្តីពីការអនុវត្តកិច្ចព្រមព្រៀងការងារ
                  ដើម្បីគាំទ្ររបាយការណ៍តម្លៃការងារផ្នែកលើបដិរុប»
                </div>
                <a href="news-detail.html" class="read-more-link">អានបន្ថែម &rarr;</a>
              </div>
            </div>

            <!-- Card 2: សកម្មភាព -->
            <div class="news-card news-list-item" data-cat="activity">
              <div class="card-image-wrapper">
                <span class="card-tag" style="background-color: #0369a1;">សកម្មភាព</span>
                <img src="{{ asset('frontend/assets/imagecms/picture/pic7.jpg') }}" alt="រូបភាពព័ត៌មាន">
              </div>
              <div class="card-body-content">
                <div class="card-meta">
                  <i class="fa-regular fa-calendar"></i> ០៨ កញ្ញា ២០២៦
                </div>
                <div class="card-title-text">
                  សិក្ខាសាលាបណ្តុះបណ្តាលគ្រូបង្រៀនផ្នែកបច្ចេកវិទ្យាព័ត៌មាន
                </div>
                <div class="card-desc">
                  គ្រូបង្រៀនជាង ៥០០ នាក់ចូលរួមវគ្គបណ្តុះបណ្តាលបច្ចេកវិទ្យាព័ត៌មានទំនើបៗ។
                </div>
                <a href="news-detail.html" class="read-more-link">អានបន្ថែម &rarr;</a>
              </div>
            </div>

            <!-- Card 4: បុគ្គលិកអប់រំ -->
            <!-- ផ្នែក «ការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ» (រចនាសម្ព័ន្ធ/ចក្ខុវិស័យ) -->
            <div class="full-width-card news-list-item" data-cat="education" style="display: none;">
              <div class="news-card p-4 bg-white rounded-4 shadow-sm border w-100 mb-4">
                <div class="card-body-content text-dark lh-lg fs-5">

                  <!-- ១. ចក្ខុវិស័យ -->
                  <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-2">១. ចក្ខុវិស័យ (Vision)</h5>
                    <p class="mb-0 ps-3 fw-medium">
                      ក្លាយជាការិយាល័យឈានមុខក្នុងការគ្រប់គ្រង និងផ្ដល់ព័ត៌មានបុគ្គលិកអប់រំ
                      ប្រកបដោយប្រសិទ្ធភាពភាពត្រឹមត្រូវ និងភាពទាន់ពេលវេលា។
                    </p>
                  </div>

                  <!-- ២. បេសកកម្ម -->
                  <div class="mb-4">
                    <h5 class="fw-bold mb-2 text-primary">២. បេសកកម្ម (Mission)</h5>
                    <p class="mb-0 ps-3 fw-medium">
                      ផ្តល់សេវាគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំប្រកបដោយគុណភាព ឆ្លើយតបនឹងតម្រូវការរបស់បុគ្គលិក និងក្រសួង
                      តាមរយៈការប្រើប្រាស់បច្ចេកវិទ្យា ការកែលម្អជាបន្តបន្ទាប់ និងការវិភាគទិន្នន័យប្រកបដោយប្រសិទ្ធភាព។
                    </p>
                  </div>

                  <!-- ៣. គោលដៅ -->
                  <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-2">៣. គោលដៅ (Goals)</h5>
                    <ul class="ps-4 mb-0 fw-medium">
                      <li class="mb-2">ការទាញទិន្នន័យយកមកប្រើប្រាស់មានដំណើរការរហ័ស និងទាន់ចិត្ត</li>
                      <li class="mb-2">ទិន្នន័យព័ត៌មានបុគ្គលិកអប់រំទាំងអស់ប្រកបដោយសុក្រឹតភាព និងជឿទុកចិត្ត</li>
                      <li class="mb-2">ទិន្នន័យព័ត៌មានរបស់បុគ្គលិកអប់រំទាំងអស់មានភាពច្បាស់លាស់
                        ដែលជួយដល់ការសម្រេចចិត្តផ្សេងៗរបស់ក្រសួង អប់រំ យុវជន និងកីឡា មន្ទីរអប់រំ យុវជន និងកីឡារាជធានី
                        ខេត្ត ការិយាល័យអប់រំ យុវជន និងកីឡាក្រុង ស្រុក</li>
                      <li class="mb-2">ប្រព័ន្ធគ្រប់គ្រងធនធានមនុស្សមានការបញ្ចូលនូវបច្ចេកវិទ្យាថ្មីៗ</li>
                      <li class="mb-2">ធ្វើបច្ចុប្បន្នភាពប្រព័ន្ធគ្រប់គ្រងធនធានមនុស្សជាប្រចាំ</li>
                    </ul>
                  </div>

                  <!-- ៤. គោលបំណង -->
                  <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-2">៤. គោលបំណង (Objectives)</h5>
                    <ul class="ps-4 mb-0 fw-medium">
                      <li class="mb-2">ជម្រុញល្បឿននៃការងារ ដោយកាត់បន្ថយការងារដែលធ្វើដដែលៗ</li>
                      <li class="mb-2">ធ្វើឱ្យបុគ្គលិកអប់រំទាំងអស់ពិសេសអ្នកដែលកាន់ប្រព័ន្ធគ្រប់គ្រងធនធានមនុស្ស
                        យល់ដឹងពីរបៀបចូលទៅទាញទិន្នន័យពីប្រព័ន្ធ</li>
                      <li class="mb-2">ពិនិត្យ និងដោះស្រាយនូវបញ្ហាដែលមានក្នុងប្រព័ន្ធជាប្រចាំ</li>
                      <li class="mb-2">ធ្វើបច្ចុប្បន្នភាពជាប្រចាំទៅតាមមតិត្រឡប់របស់អ្នកដែលប្រើប្រាស់ប្រព័ន្ធ</li>
                      <li class="mb-2">កាត់បន្ថយការប្រមូលទិន្នន័យតាមរយៈក្រដាស ទៅជាការប្រមូលទិន្នន័យតាមទម្រង់ឌីជីថល
                      </li>
                      <li class="mb-2">បណ្ដុះបណ្ដាលបុគ្គលិកអប់រំទាំងអស់ឱ្យអាចប្រើប្រាស់ប្រព័ន្ធបានយ៉ាងមានប្រសិទ្ធភាព
                      </li>
                    </ul>
                  </div>

                  <div class="mt-4 pt-3 border-top text-center">
                    <h5 class="fw-bold text-danger mb-3">រចនាសម្ព័ន្ធការិយាល័យគ្រប់គ្រងព័ត៌មានបុគ្គលិកអប់រំ
                      បច្ចុប្បន្ន</h5>
                    <img src="{{ asset('frontend/assets/imagecms/picture/structure-hrmis.png') }}" alt="រចនាសម្ព័ន្ធ"
                      class="img-fluid rounded-3 border">
                  </div>

                </div>
              </div>
            </div>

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