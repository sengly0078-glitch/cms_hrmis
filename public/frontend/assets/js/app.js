/* ==========================================================================
   Cambodian Education / Government CMS — app.js
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {

  /* ------------------------------------------------------------------
     1. Active navigation highlighting (auto based on current page)
  ------------------------------------------------------------------ */
  (function setActiveNav() {
    const path = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.main-navbar .nav-link').forEach(link => {
      const href = link.getAttribute('href');
      if (href === path) {
        link.classList.add('active');
      }
    });
  })();

  /* ------------------------------------------------------------------
     2. Footer current year
  ------------------------------------------------------------------ */
  document.querySelectorAll('.current-year').forEach(el => {
    el.textContent = new Date().getFullYear();
  });

  /* ------------------------------------------------------------------
     3. Back to top button
  ------------------------------------------------------------------ */
  const backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('show', window.scrollY > 400);
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ------------------------------------------------------------------
     4. Animated statistics counters
  ------------------------------------------------------------------ */
  const counters = document.querySelectorAll('.stat-number[data-count]');
  if (counters.length) {
    const animateCounter = (el) => {
      const target = parseInt(el.getAttribute('data-count'), 10);
      const duration = 1600;
      const startTime = performance.now();
      function tick(now) {
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = Math.floor(eased * target);
        el.textContent = value.toLocaleString('en-US');
        if (progress < 1) {
          requestAnimationFrame(tick);
        } else {
          el.textContent = target.toLocaleString('en-US');
        }
      }
      requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });

    counters.forEach(c => observer.observe(c));
  }

  /* ------------------------------------------------------------------
     5. News search (news.html)
  ------------------------------------------------------------------ */
  const newsSearchInput = document.getElementById('newsSearchInput');
  const newsItems = document.querySelectorAll('.news-list-item');
  if (newsSearchInput && newsItems.length) {
    newsSearchInput.addEventListener('input', () => {
      const q = newsSearchInput.value.trim().toLowerCase();
      newsItems.forEach(item => {
        const title = item.dataset.title ? item.dataset.title.toLowerCase() : item.textContent.toLowerCase();
        item.style.display = title.includes(q) ? '' : 'none';
      });
    });
  }

  /* News category filter (news.html sidebar) */
  const newsCatLinks = document.querySelectorAll('.sidebar-cat-list [data-cat]');
  if (newsCatLinks.length && newsItems.length) {
    newsCatLinks.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        newsCatLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');
        const cat = link.getAttribute('data-cat');
        newsItems.forEach(item => {
          if (cat === 'all' || item.getAttribute('data-cat') === cat) {
            item.style.display = '';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });
  }

  /* Simple client-side pagination interaction (visual only, no real paging of data needed) */
  document.querySelectorAll('.custom-pagination .page-link').forEach(link => {
    link.addEventListener('click', (e) => {
      if (link.closest('.page-item').classList.contains('disabled')) { e.preventDefault(); return; }
      e.preventDefault();
      const pag = link.closest('.custom-pagination');
      pag.querySelectorAll('.page-item').forEach(li => li.classList.remove('active'));
      const parentItem = link.closest('.page-item');
      if (!isNaN(parseInt(link.textContent))) {
        parentItem.classList.add('active');
      }
      window.scrollTo({ top: document.querySelector('main')?.offsetTop || 0, behavior: 'smooth' });
    });
  });

  /* ------------------------------------------------------------------
     6. School search & filter (schools.html)
  ------------------------------------------------------------------ */
  const schoolFilterForm = document.getElementById('schoolFilterForm');
  const schoolCards = document.querySelectorAll('.school-item');
  if (schoolFilterForm && schoolCards.length) {
    const applyFilter = () => {
      const province = document.getElementById('filterProvince')?.value || '';
      const type = document.getElementById('filterType')?.value || '';
      const keyword = (document.getElementById('filterKeyword')?.value || '').trim().toLowerCase();

      let visibleCount = 0;
      schoolCards.forEach(card => {
        const matchProvince = !province || card.dataset.province === province;
        const matchType = !type || card.dataset.type === type;
        const matchKeyword = !keyword || card.dataset.name.toLowerCase().includes(keyword);
        const show = matchProvince && matchType && matchKeyword;
        card.style.display = show ? '' : 'none';
        if (show) visibleCount++;
      });

      const emptyState = document.getElementById('schoolEmptyState');
      if (emptyState) emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    };

    schoolFilterForm.addEventListener('submit', (e) => { e.preventDefault(); applyFilter(); });
    document.getElementById('filterKeyword')?.addEventListener('input', applyFilter);
    document.getElementById('filterProvince')?.addEventListener('change', applyFilter);
    document.getElementById('filterType')?.addEventListener('change', applyFilter);
  }

  /* ------------------------------------------------------------------
     7. Document search & category filter (documents.html)
  ------------------------------------------------------------------ */
  // const docSearchInput = document.getElementById('docSearchInput');
  // const docRows = document.querySelectorAll('.doc-row');
  // const docTabs = document.querySelectorAll('.category-tabs .nav-link');

  // function applyDocFilters() {
  //   const q = (docSearchInput?.value || '').trim().toLowerCase();
  //   const activeTab = document.querySelector('.category-tabs .nav-link.active');
  //   const cat = activeTab ? activeTab.dataset.cat : 'all';

  //   docRows.forEach(row => {
  //     const matchCat = cat === 'all' || row.dataset.cat === cat;
  //     const matchQuery = !q || row.dataset.title.toLowerCase().includes(q);
  //     row.style.display = matchCat && matchQuery ? '' : 'none';
  //   });
  // }
  // if (docSearchInput) docSearchInput.addEventListener('input', applyDocFilters);
  // if (docTabs.length) {
  //   docTabs.forEach(tab => {
  //     tab.addEventListener('click', (e) => {
  //       e.preventDefault();
  //       docTabs.forEach(t => t.classList.remove('active'));
  //       tab.classList.add('active');
  //       applyDocFilters();
  //     });
  //   });
  // }

  /* Download demo toast */
  document.querySelectorAll('.doc-download-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      showToast('ការទាញយកឯកសារបានចាប់ផ្តើម', 'success');
    });
  });

  /* ------------------------------------------------------------------
     8. Event filtering (events.html)
  ------------------------------------------------------------------ */
  const eventFilterBtns = document.querySelectorAll('.event-filter-btn');
  const eventCards = document.querySelectorAll('.event-card');
  if (eventFilterBtns.length && eventCards.length) {
    eventFilterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        eventFilterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const month = btn.dataset.month;
        eventCards.forEach(card => {
          card.style.display = (month === 'all' || card.dataset.month === month) ? '' : 'none';
        });
      });
    });
  }

  /* ------------------------------------------------------------------
     9. Contact form validation + toast
  ------------------------------------------------------------------ */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (!contactForm.checkValidity()) {
        contactForm.classList.add('was-validated');
        return;
      }
      contactForm.classList.add('was-validated');
      showToast('សារបស់អ្នកត្រូវបានផ្ញើដោយជោគជ័យ! យើងនឹងឆ្លើយតបក្នុងពេលឆាប់ៗនេះ។', 'success');
      contactForm.reset();
      contactForm.classList.remove('was-validated');
    });
  }

  /* Generic toast helper */
  window.showToast = function (message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) { alert(message); return; }
    const id = 'toast-' + Date.now();
    const bg = type === 'success' ? 'text-bg-primary' : 'text-bg-danger';
    const toastHTML = `
      <div id="${id}" class="toast align-items-center ${bg} border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body"><i class="fa-solid fa-circle-check me-2"></i>${message}</div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>`;
    container.insertAdjacentHTML('beforeend', toastHTML);
    const toastEl = document.getElementById(id);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
  };

  /* ------------------------------------------------------------------
     10. Image gallery / lightbox (simple modal-based)
  ------------------------------------------------------------------ */
  const galleryItems = document.querySelectorAll('.gallery-item[data-full]');
  const lightboxModalEl = document.getElementById('lightboxModal');
  if (galleryItems.length && lightboxModalEl) {
    const lightboxImg = document.getElementById('lightboxImage');
    const lightboxModal = new bootstrap.Modal(lightboxModalEl);
    galleryItems.forEach(item => {
      item.addEventListener('click', () => {
        lightboxImg.src = item.getAttribute('data-full');
        lightboxModal.show();
      });
    });
  }

  /* ------------------------------------------------------------------
     11. Search icon toggles search box in header
  ------------------------------------------------------------------ */
  const searchToggle = document.querySelector('.search-toggle-btn');
  const searchBox = document.querySelector('.header-search-box');
  if (searchToggle && searchBox) {
    searchToggle.addEventListener('click', () => {
      searchBox.classList.toggle('show');
      if (searchBox.classList.contains('show')) {
        searchBox.querySelector('input')?.focus();
      }
    });
  }

  /* ------------------------------------------------------------------
     12. Smooth scroll for in-page anchors
  ------------------------------------------------------------------ */
  document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ------------------------------------------------------------------
     13. Bootstrap carousel — ensure autoplay config
  ------------------------------------------------------------------ */
  const heroCarouselEl = document.getElementById('heroCarousel');
  if (heroCarouselEl && window.bootstrap) {
    new bootstrap.Carousel(heroCarouselEl, { interval: 5000, ride: 'carousel', pause: 'hover' });
  }

});
