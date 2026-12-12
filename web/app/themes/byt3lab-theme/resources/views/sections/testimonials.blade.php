<section class="c-testimonials" style="background-image: url('{{ $background }}');">
    <div class="container">

        <div class="c-testimonials__carousel">
            @foreach($testimonials as $index => $testimonial)
                <div @class(['m-testimonial-slide', 'is-active' => $index === 0])>
                    <div class="a-avatar m-testimonial-slide__avatar">
                        <img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['alt'] }}" class="a-avatar__img">
                    </div>
                    <blockquote class="m-testimonial-slide__blockquote">
                        <span class="m-testimonial-slide__quote-mark">“</span>
                        {{ $testimonial['quote'] }}
                        <span class="m-testimonial-slide__quote-mark">”</span>
                    </blockquote>
                    <div class="m-testimonial-slide__author">
                        <h3 class="m-testimonial-slide__name">{{ $testimonial['author'] }}</h3>
                        <p class="m-testimonial-slide__role">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="m-carousel-nav">
            @foreach($testimonials as $index => $testimonial)
                <button @class(['m-carousel-nav__dot', 'is-active' => $index === 0])
                        data-slide="{{ $index }}"
                        aria-label="Slide {{ $index + 1 }}">
                </button>
            @endforeach
        </div>

    </div>
</section>
