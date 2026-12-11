<section class="c-pricing" @style(['background-image' => "url('{$background}')"])>
    <div class="container">

        <div class="c-pricing__header">
            <h2 class="a-title a-title--section c-pricing__main-title">{{ $title }}</h2>
            <p class="c-pricing__subtitle">{{ $subtitle }}</p>
        </div>

        <div class="c-pricing__grid">
            @foreach($plans as $plan)
                <div @class(['m-pricing-card', 'm-pricing-card--featured' => $plan['featured']])>
                    @if($plan['badge'])
                        <div class="m-pricing-card__badge">{{ $plan['badge'] }}</div>
                    @endif

                    <div class="m-pricing-card__header">
                        <span class="m-pricing-card__plan">{{ $plan['plan'] }}</span>
                        <div class="m-pricing-card__price">
                            <span class="m-pricing-card__currency">{{ $plan['currency'] }}</span>{{ $plan['price'] }}<span class="m-pricing-card__period">{{ $plan['period'] }}</span>
                        </div>
                        <p class="m-pricing-card__description">{{ $plan['description'] }}</p>
                    </div>

                    <ul class="m-pricing-card__features">
                        @foreach($plan['features'] as $feature)
                            <li @class([
                                'm-pricing-card__feature',
                                'm-pricing-card__feature--disabled' => !$feature['enabled'],
                            ])>
                                @if($feature['enabled'])
                                    <svg class="m-pricing-card__feature-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                @endif
                                {{ $feature['text'] }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="m-pricing-card__footer">
                        <a href="{{ $plan['cta']['url'] }}" @class(['a-button', 'a-button--' . $plan['cta']['variant'], 'm-pricing-card__btn'])>
                            {{ $plan['cta']['text'] }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
