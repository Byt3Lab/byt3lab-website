<div class="c-portfolio-modal" data-portfolio-modal hidden>
    <div class="c-portfolio-modal__backdrop" data-portfolio-modal-close aria-hidden="true"></div>

    <div class="c-portfolio-modal__content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="portfolio-modal-title">

        <button type="button"
                class="c-portfolio-modal__close"
                data-portfolio-modal-close
                aria-label="Fermer la fenêtre">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>

        <div class="c-portfolio-modal__media">
            <img src="" alt="" data-portfolio-modal-image loading="lazy">
        </div>

        <div class="c-portfolio-modal__body">
            <h3 id="portfolio-modal-title" class="c-portfolio-modal__title" data-portfolio-modal-title></h3>

            {{-- Petite barre de séparation --}}
            <div class="c-portfolio-modal__separator"></div>

            <p class="c-portfolio-modal__description" data-portfolio-modal-description></p>

            <a href="#" class="a-button a-button--primary c-portfolio-modal__cta" data-portfolio-modal-link>
                Voir le projet complet
            </a>
        </div>

    </div>
</div>
