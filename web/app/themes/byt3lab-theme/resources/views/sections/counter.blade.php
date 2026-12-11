<section class="o-counter-section position-relative overflow-hidden py-5 d-flex align-items-center">
    <div class="o-counter-section__overlay position-absolute top-0 start-0 w-100 h-100"></div>
    <img src="{{ $background }}"
      alt="{{ $imageAlt }}"
      class="o-counter-section__bg position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
      loading="lazy">

    <div class="container position-relative content-layer py-4">
        <div class="row g-4 justify-content-center">
            @foreach($counters as $counter)
                <div class="col-sm-6 col-lg-3">
                    <div class="m-counter-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                        <span class="a-feature-icon mb-3">{!! $counter['icon'] !!}</span>
                        <span class="a-counter-value text-primary-custom fw-bold d-block mb-2" data-target="{{ $counter['target'] }}">0</span>
                        <h3 class="a-counter-label text-uppercase text-white tracking-wider small m-0">{{ $counter['label'] }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
