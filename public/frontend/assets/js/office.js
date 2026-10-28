document.addEventListener('DOMContentLoaded', function () {
  const categoryLinks = document.querySelectorAll('.sidebar-cat-list a');
  const newsItems = document.querySelectorAll('.news-list-item');
  const subTitleEl = document.getElementById('sub-office-title');
  const officeCountEl = document.getElementById('office-count');
  const emptyStateEl = document.getElementById('empty-state');

  // រាប់ចំនួន Badge
  function updateBadgeCounts() {
    const counts = { 'new': 0, 'announce': 0, 'activity': 0, 'education': 0, 'human': 0, 'other': 0 };
    newsItems.forEach(item => {
      const cat = item.getAttribute('data-cat');
      if (counts[cat] !== undefined) counts[cat]++;
    });

    for (const [key, count] of Object.entries(counts)) {
      const badgeEl = document.getElementById(`badge-${key}`);
      if (badgeEl) badgeEl.textContent = count;
    }
  }

  // មុខងារ Filter
  function filterCategory(selectedCat, categoryText = '', badgeCount = 0) {
    let visibleCount = 0;

    newsItems.forEach((item) => {
      const itemCat = item.getAttribute('data-cat');
      const parentWrapper = item.closest('.full-width-card');

      if (selectedCat === 'all' || selectedCat === '') {
        // លាក់ Card រចនាសម្ព័ន្ធពេលនៅទំព័រ All
        if (parentWrapper) {
          parentWrapper.style.display = 'none';
          return;
        }

        item.style.display = 'flex';
        visibleCount++;
      } else if (itemCat === selectedCat) {
        if (parentWrapper) {
          parentWrapper.style.display = 'block';
        } else {
          item.style.display = 'flex';
        }
        visibleCount++;
      } else {
        item.style.display = 'none';
        if (parentWrapper) parentWrapper.style.display = 'none';
      }
    });

    if (subTitleEl) subTitleEl.textContent = (selectedCat === 'all' || selectedCat === '') ? 'ទាំងអស់' : categoryText;
    if (officeCountEl) officeCountEl.textContent = (selectedCat === 'all' || selectedCat === '') ? visibleCount : badgeCount;

    if (emptyStateEl) {
      if (visibleCount === 0) emptyStateEl.classList.remove('d-none');
      else emptyStateEl.classList.add('d-none');
    }
  }

  // Sidebar Click Event
  categoryLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      categoryLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');

      const badge = this.querySelector('.badge');
      const badgeCount = badge ? badge.textContent.trim() : 0;
      
      const clone = this.cloneNode(true);
      if (clone.querySelector('.badge')) clone.querySelector('.badge').remove();
      if (clone.querySelector('i')) clone.querySelector('i').remove();

      let categoryText = clone.textContent.trim().replace(/^ការិយាល័យ\s*/, '');
      const category = this.getAttribute('data-cat');

      filterCategory(category, categoryText, badgeCount);
    });
  });

  // Navbar Click Event -> Show All (លាក់រចនាសម្ព័ន្ធ)
  const officeNavLinks = document.querySelectorAll('a[href*="office"], .nav-link-office');
  officeNavLinks.forEach(navLink => {
    navLink.addEventListener('click', function () {
      categoryLinks.forEach(l => l.classList.remove('active'));
      filterCategory('all');
    });
  });

  // Default Initial Run
  updateBadgeCounts();
  filterCategory('all');
});