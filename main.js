// Main JavaScript file for additional functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded successfully');
    
    // Add animation to casino cards on scroll
    const casinoCards = document.querySelectorAll('.product-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    casinoCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
    
    // ============ LOAD MORE FUNCTIONALITY ============
    const loadMoreBtn = document.getElementById('loadMoreCasinos');
    const showingCount = document.getElementById('showingCount');
    const totalCount = document.getElementById('totalCount');
    
    if (loadMoreBtn && casinoCards.length > 0) {
        // Set initial counts
        const visibleCards = Array.from(casinoCards).filter(card => 
            card.style.display !== 'none'
        );
        
        if (showingCount) showingCount.textContent = visibleCards.length;
        if (totalCount) totalCount.textContent = casinoCards.length;
        
        // Check if we need load more button
        const initialShow = 8; // Show 8 cards initially
        let currentlyShowing = initialShow;
        
        // Hide cards beyond initial count
        casinoCards.forEach((card, index) => {
            if (index >= initialShow) {
                card.style.display = 'none';
            }
        });
        
        // Update showing count
        if (showingCount) {
            const currentlyVisible = Math.min(initialShow, visibleCards.length);
            showingCount.textContent = currentlyVisible;
        }
        
        // Show load more button if there are more cards
        if (casinoCards.length > initialShow) {
            loadMoreBtn.style.display = 'inline-flex';
        }
        
        // Load more functionality
        loadMoreBtn.addEventListener('click', function() {
            const cardsToShow = 4; // Show 4 more cards each click
            const endIndex = currentlyShowing + cardsToShow;
            
            // Show next batch of cards
            for (let i = currentlyShowing; i < endIndex && i < casinoCards.length; i++) {
                if (casinoCards[i].style.display === 'none') {
                    casinoCards[i].style.display = 'flex';
                    // Trigger animation
                    setTimeout(() => {
                        casinoCards[i].style.opacity = '1';
                        casinoCards[i].style.transform = 'translateY(0)';
                    }, 100);
                }
            }
            
            currentlyShowing = Math.min(endIndex, casinoCards.length);
            
            // Update showing count
            if (showingCount) {
                showingCount.textContent = currentlyShowing;
            }
            
            // Hide button if all cards are shown
            if (currentlyShowing >= casinoCards.length) {
                loadMoreBtn.style.display = 'none';
            }
            
            // Scroll to newly loaded cards
            const lastVisibleCard = casinoCards[Math.min(currentlyShowing - 1, casinoCards.length - 1)];
            if (lastVisibleCard) {
                lastVisibleCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
        
        // Update counts when filtering/searching
        function updatePagination() {
            const visibleCards = Array.from(casinoCards).filter(card => 
                card.style.display !== 'none'
            );
            
            if (showingCount) showingCount.textContent = visibleCards.length;
            
            // Reset load more if all cards are hidden
            if (visibleCards.length <= initialShow) {
                loadMoreBtn.style.display = 'none';
            } else {
                loadMoreBtn.style.display = 'inline-flex';
            }
        }
        
        // Listen for filter changes
        document.addEventListener('filterChanged', updatePagination);
    }
});