<section class="c-about">
    <div class="c-about__inner">

        <div class="c-about__content">
            <span class="c-about__subtitle">{{ $subtitle }}</span>
            <h2 class="a-title a-title--section c-about__title">{{ $title }}</h2>
            <p class="c-about__text">{{ $text }}</p>

            <ul class="c-about__features">
                @foreach($features as $feature)
                    <li class="c-about__feature-item">
                        <svg class="c-about__feature-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span class="c-about__feature-text">{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="c-about__cover">
            <img src="{{ $image }}" alt="{{ $imageAlt }}" class="c-about__img">
        </div>

    </div>
</section>
