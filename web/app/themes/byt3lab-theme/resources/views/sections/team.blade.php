<section class="o-team py-5 bg-light">
    <div class="container">

        <div class="text-center mb-5">
            <span class="text-uppercase a-subtitle fw-bold text-success small tracking-wider">{{ $subtitle }}</span>
            <h2 class="fw-bold a-title text-dark mt-2 text-uppercase">{!! $title !!}</h2>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($members as $member)
                <div class="col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                    <article class="m-team-card text-center">
                        <div class="m-team-card__image-wrapper">
                            <div class="m-team-card__dots m-team-card__dots--top"></div>
                            <div class="m-team-card__dots m-team-card__dots--bottom"></div>

                            <div class="m-team-card__img-container">
                                <img src="{{ $member['image'] }}" alt="{{ $member['alt'] }}" class="m-team-card__img">
                            </div>

                            <div class="m-team-card__overlay d-flex align-items-center justify-content-center gap-2">
                                @if(!empty($member['socials']['facebook']))
                                    <a href="{{ $member['socials']['facebook'] }}" class="a-social-link a-social-link--light" aria-label="Facebook">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                                    </a>
                                @endif

                                @if(!empty($member['socials']['twitter']))
                                    <a href="{{ $member['socials']['twitter'] }}" class="a-social-link a-social-link--light" aria-label="Twitter">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                                    </a>
                                @endif

                                @if(!empty($member['socials']['linkedin']))
                                    <a href="{{ $member['socials']['linkedin'] }}" class="a-social-link a-social-link--light" aria-label="LinkedIn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="m-team-card__info mt-3">
                            <h3 class="m-team-card__name text-dark mb-1">{{ $member['name'] }}</h3>
                            <p class="m-team-card__role text-muted small">{{ $member['role'] }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

    </div>
</section>
