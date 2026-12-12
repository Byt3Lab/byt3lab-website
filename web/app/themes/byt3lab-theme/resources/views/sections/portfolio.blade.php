<section class="c-portfolio py-5 bg-white">

    <div class="container mb-5">
        <div class="text-center">
            <h2 class="fw-bold a-title text-dark text-uppercase">{{ $title }}</h2>
            <p class="text-muted a-subtitle small max-w-2xl mx-auto mt-2">{{ $subtitle }}</p>
        </div>
    </div>

    <div class="container-fluid px-0">
        <div class="row g-0 justify-content-center">
            @foreach($projects as $project)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <article class="m-portfolio-card position-relative overflow-hidden"
                            data-portfolio-card
                            data-project-title="{{ $project['title'] }}"
                            data-project-image="{{ $project['image'] }}"
                            data-project-alt="{{ $project['alt'] }}"
                            data-project-description="{{ $project['longDescription'] }}"
                            data-project-url="{{ $project['projectUrl'] }}"
                            role="button"
                            tabindex="0"
                            aria-label="Voir les détails de {{ $project['title'] }}">
                        <img src="{{ $project['image'] }}"
                            alt="{{ $project['alt'] }}"
                            class="m-portfolio-card__img img-fluid w-100"
                            loading="lazy">

                        <div class="m-portfolio-card__overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4">
                            <span class="m-portfolio-card__title bg-white text-dark px-3 py-2 mb-4 text-uppercase fw-bold small tracking-wider shadow-sm">
                                {{ $project['title'] }}
                            </span>
                            <div class="d-flex gap-3">
                                <button type="button"
                                        class="a-portfolio-btn d-flex align-items-center justify-content-center bg-white text-success rounded-circle shadow-sm border-0"
                                        aria-label="Aperçu de {{ $project['title'] }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                </button>
                                <a href="{{ $project['projectUrl'] }}"
                                  class="a-portfolio-btn d-flex align-items-center justify-content-center bg-white text-success rounded-circle shadow-sm"
                                  aria-label="Ouvrir la page {{ $project['title'] }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Modal projet (masquée par défaut, gérée par portfolio.js) --}}
    @include('components.portfolio-modal')

</section>
