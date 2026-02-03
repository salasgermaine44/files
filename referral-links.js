// referral-links.js - Add referral links to casino card elements
document.addEventListener('DOMContentLoaded', function() {
    // Function to add referral links to a card
    function addReferralLinks(card) {
        const referralLink = card.getAttribute('data-referral-link');
        if (!referralLink) return;
        
        // 1. Link "Join Now" button
        const joinButton = card.querySelector('.card-actions button');
        if (joinButton) {
            joinButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                window.open(referralLink, '_blank', 'noopener,noreferrer');
            });
            joinButton.style.cursor = 'pointer';
        }
        
        // 2. Bonus highlight clickable
        const bonusHighlight = card.querySelector('.bonus-highlight');
        if (bonusHighlight) {
            bonusHighlight.style.cursor = 'pointer';
            bonusHighlight.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                window.open(referralLink, '_blank', 'noopener,noreferrer');
            });
        }
        
        // 3. Make entire card clickable (excluding already linked elements)
        card.style.cursor = 'pointer';
        card.addEventListener('click', function(e) {
            if (!e.target.closest('a') && !e.target.closest('button') && !e.target.closest('.payment-icons')) {
                window.open(referralLink, '_blank', 'noopener,noreferrer');
            }
        });
    }
    
    // Add links to existing cards
    const casinoCards = document.querySelectorAll('.product-card');
    casinoCards.forEach(addReferralLinks);
    
    // Observe for dynamically added cards (if any)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1 && node.classList && node.classList.contains('product-card')) {
                    addReferralLinks(node);
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
});