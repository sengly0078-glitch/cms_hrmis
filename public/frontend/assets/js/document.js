document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("docSearchInput");
    const categoryTabs = document.querySelectorAll(".category-tabs .nav-link");
    const docRows = document.querySelectorAll(".doc-row");

    // ១. មុខងារ Filter តាម Category + Animation
    categoryTabs.forEach(tab => {
        tab.addEventListener("click", function (e) {
            e.preventDefault();

            // ដោះ active ពី tab ផ្សេង
            categoryTabs.forEach(t => t.classList.remove("active"));
            this.classList.add("active");

            const selectedCat = this.getAttribute("data-cat");

            docRows.forEach((row, index) => {
                const rowCat = row.getAttribute("data-cat");

                if (selectedCat === "all" || rowCat === selectedCat) {
                    row.style.display = "flex";
                    // បន្ថែម Staggered Animation ឲ្យវាលោតចេញមកម្ដងមួយៗរលូន
                    row.style.animation = `fadeInUp 0.4s ease forwards ${index * 0.05}s`;
                } else {
                    row.style.display = "none";
                }
            });
        });
    });

    // ២. មុខងារ Search Filter
    searchInput.addEventListener("keyup", function () {
        const filterValue = this.value.toLowerCase().trim();

        docRows.forEach(row => {
            const title = row.getAttribute("data-title") ? row.getAttribute("data-title").toLowerCase() : "";

            if (title.includes(filterValue)) {
                row.style.display = "flex";
                row.style.animation = "fadeInUp 0.3s ease forwards";
            } else {
                row.style.display = "none";
            }
        });
    });
});