<section class="c-hero">
    <div class="c-hero__slider">
        @foreach($slides as $index => $slide)
            <div class="c-hero__slide {{ $index === 0 ? 'is-active' : '' }}"
                 style="background-image: linear-gradient({{ $slide['overlay'] }}, {{ $slide['overlay'] }}), url('{{ $slide['image'] }}');">
                <div class="container c-hero__container">
                    <span class="c-hero__subtitle">{{ $slide['subtitle'] }}</span>
                    <h1 class="a-title a-title--hero c-hero__title">{{ $slide['title'] }}</h1>
                    <p class="c-hero__text">{{ $slide['text'] }}</p>
                    @if(!empty($slide['cta']['text']))
                        <div class="c-hero__actions">
                            <a href="{{ $slide['cta']['url'] }}" class="a-button a-button--primary">
                                {{ $slide['cta']['text'] }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="c-hero__nav">
        <button class="c-hero__nav-btn c-hero__nav-btn--prev" aria-label="Slide précédent">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button class="c-hero__nav-btn c-hero__nav-btn--next" aria-label="Slide suivant">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
        </button>
    </div>

    {{-- Les dots sont générés dynamiquement par hero.js — laisser vide --}}
    <div class="c-hero__dots"></div>
</section>
