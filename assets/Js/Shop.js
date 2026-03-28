/**
 * FILTRE DE RECHERCHE DES BOUTIQUES
 * Permet de filtrer les cartes selon le nom saisi
 */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('shop-search');
    const shopCards = document.querySelectorAll('.shop-card-item');

    if(searchInput) {
        searchInput.addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();

            shopCards.forEach(card => {
                const name = card.querySelector('.shop-name').textContent.toLowerCase();
                if(name.includes(term)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});