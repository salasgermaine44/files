// casino-list.js
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality for buttons
    const filterButtons = document.querySelectorAll('.filter-btn');
    const casinoCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if(this.tagName === 'A') {
                // If it's a link, let it navigate naturally
                return;
            }
            
            e.preventDefault();
            
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            // Filter casino cards
            casinoCards.forEach(card => {
                if (filterValue === 'all') {
                    card.style.display = 'flex';
                } else {
                    const categories = card.getAttribute('data-category');
                    if (categories && categories.toLowerCase().includes(filterValue)) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
            
            // Update URL without reload
            const url = new URL(window.location);
            if(filterValue === 'all') {
                url.searchParams.delete('filter');
            } else {
                url.searchParams.set('filter', filterValue);
            }
            window.history.pushState({}, '', url);
        });
    });
    
    // Update active state based on URL
    function updateActiveFilter() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentFilter = urlParams.get('filter') || 'all';
        
        filterButtons.forEach(btn => {
            const btnFilter = btn.getAttribute('data-filter');
            if(btnFilter === currentFilter) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }
    
    updateActiveFilter();
    
    // Listen for browser back/forward buttons
    window.addEventListener('popstate', updateActiveFilter);
});