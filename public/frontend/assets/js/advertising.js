
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('#pubTabs .nav-link');
    const pubItems = document.querySelectorAll('#publicationList .pub-item');
    const searchInput = document.getElementById('pubSearchInput');

    // មុខងារ Filter និង Search ដើរទន្ទឹមគ្នា
    function filterPublications() {
        const activeBtn = document.querySelector('#pubTabs .nav-link.active');
        const filterValue = activeBtn ? activeBtn.getAttribute('data-filter') : 'all';
        const searchValue = searchInput ? searchInput.value.toLowerCase().trim() : '';

        pubItems.forEach(item => {
            const itemCat = item.getAttribute('data-cat');
            const itemTitle = item.getAttribute('data-title') ? item.getAttribute('data-title').toLowerCase() : '';
            const itemText = item.textContent.toLowerCase();

            // ពិនិត្យ Category
            const matchesCategory = (filterValue === 'all' || itemCat === filterValue);
            // ពិនិត្យ Search Input
            const matchesSearch = (searchValue === '' || itemTitle.includes(searchValue) || itemText.includes(searchValue));

            if (matchesCategory && matchesSearch) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Event ពេលចុចលើ Tab (ទាំងអស់, ទស្សនាវដ្ដី, ...)
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterPublications();
        });
    });

    // Event ពេលវាយស្វែងរកក្នុង Search Box
    if (searchInput) {
        searchInput.addEventListener('input', filterPublications);
    }
});