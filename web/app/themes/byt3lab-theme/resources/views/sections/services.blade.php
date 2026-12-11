<section class="c-services">
    <div class="container">

        <div class="c-services__header">
            <h2 class="a-title a-title--section c-services__main-title">{{ $title }}</h2>
            <p class="c-services__subtitle">{{ $subtitle }}</p>
        </div>

        <div class="c-services__grid">
            @foreach($services as $service)
                <div @class(['m-service-card', 'is-active' => $service['active']])>
                    <div class="m-service-card__icon">{!! $service['icon'] !!}</div>
                    <h3 class="m-service-card__title">{{ $service['title'] }}</h3>
                    <p class="m-service-card__text">{{ $service['text'] }}</p>
                </div>
            @endforeach
        </div>

    </div>
</section>
