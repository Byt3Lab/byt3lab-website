<section class="c-features-cta">
    <div class="container">

        <div class="c-features-cta__header m-features-grid">
            @foreach($features as $feature)
                <div class="m-features-grid__item">
                    <div class="a-badge-icon">{!! $feature['icon'] !!}</div>
                    <h3 class="m-features-grid__title">{{ $feature['title'] }}</h3>
                    <p class="m-features-grid__text">{{ $feature['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="c-features-cta__body m-cta-split">

            <div class="m-cta-split__preview">
                <img src="{{ $cta['image'] }}" alt="{{ $cta['imageAlt'] }}" class="m-cta-split__img">
            </div>

            <div class="m-cta-split__content">
                <h2 class="a-title a-title--section m-cta-split__title">{{ $cta['title'] }}</h2>
                <p class="m-cta-split__text">{{ $cta['text'] }}</p>

                <div class="m-cta-split__services">
                    @foreach($cta['services'] as $service)
                        <div class="m-cta-split__service-item">
                            <div class="a-badge-icon a-badge-icon--small">{!! $service['icon'] !!}</div>
                            <div class="m-cta-split__service-info">
                                <h4 class="m-cta-split__service-title">{{ $service['title'] }}</h4>
                                <p class="m-cta-split__service-text">{{ $service['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="m-cta-split__footer">
                    <span>{{ $cta['footerText'] }}</span>
                    <a href="{{ $cta['footerLink']['url'] }}" class="a-link a-link--highlight">
                        {{ $cta['footerLink']['text'] }}
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>
