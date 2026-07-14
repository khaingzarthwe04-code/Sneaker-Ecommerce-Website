// product page sidebar filter 
   document.addEventListener('DOMContentLoaded', function() {
            const filterHeaders = document.querySelectorAll('.filter-section h3');
            filterHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const ul = this.nextElementSibling;
                    ul.style.display = ul.style.display === 'none' || ul.style.display === '' ? 'block' : 'none';
                });
            });

            const hideFiltersLink = document.querySelector('.filters a');
            const sidebar = document.querySelector('.sidebar');
            hideFiltersLink.addEventListener('click', function() {
                if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                    sidebar.style.display = 'block';
                    hideFiltersLink.innerHTML = 'Hide Filters <i class="fas fa-filter"></i>';
                } else {
                    sidebar.style.display = 'none';
                    hideFiltersLink.innerHTML = 'Show Filters <i class="fas fa-filter"></i>';
                }
            });
        });