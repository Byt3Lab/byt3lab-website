const PortfolioModal = {
    init() {

        console.log("test js");

        const modal = document.querySelector('[data-portfolio-modal]');
        const cards = document.querySelectorAll('[data-portfolio-card]');

        if (!modal || !cards.length) return;

        const imageEl = modal.querySelector('[data-portfolio-modal-image]');
        const titleEl = modal.querySelector('[data-portfolio-modal-title]');
        const descriptionEl = modal.querySelector('[data-portfolio-modal-description]');
        const linkEl = modal.querySelector('[data-portfolio-modal-link]');
        const closeEls = modal.querySelectorAll('[data-portfolio-modal-close]');
        const closeBtn = modal.querySelector('.c-portfolio-modal__close');

        let lastFocused = null;

        const openModal = (card) => {
            lastFocused = document.activeElement;

            titleEl.textContent = card.dataset.projectTitle || '';
            descriptionEl.textContent = card.dataset.projectDescription || '';
            imageEl.src = card.dataset.projectImage || '';
            imageEl.alt = card.dataset.projectAlt || '';
            linkEl.href = card.dataset.projectUrl || '#';

            modal.hidden = false;
            document.body.style.overflow = 'hidden';

            // Force reflow pour que la transition d'opacité s'applique
            void modal.offsetHeight;
            modal.classList.add('is-open');

            if (closeBtn) closeBtn.focus();
        };

        const closeModal = () => {
            modal.classList.remove('is-open');
            document.body.style.overflow = '';

            const finalize = () => {
                modal.hidden = true;
                if (lastFocused && typeof lastFocused.focus === 'function') {
                    lastFocused.focus();
                }
            };

            // Sécurité si aucune transition (navigateur sans support)
            const timeout = setTimeout(finalize, 350);
            modal.addEventListener('transitionend', () => {
                clearTimeout(timeout);
                finalize();
            }, { once: true });
        };

        cards.forEach((card) => {
            card.addEventListener('click', (e) => {
                // Le lien externe déclenche sa propre navigation — on ne l'intercepte pas
                if (e.target.closest('a')) return;
                openModal(card);
            });

            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(card);
                }
            });
        });

        closeEls.forEach((el) => el.addEventListener('click', closeModal));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });
    }
};

export default PortfolioModal;
