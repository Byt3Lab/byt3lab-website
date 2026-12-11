<section class="o-about-tools py-5">
    <div class="container py-md-5">

        <div class="row mb-5">
            <div class="col-12 text-center">
                <span class="a-title-sub text-uppercase d-block mb-2">{{ $subtitle }}</span>
                <h2 class="text-white a-title text-uppercase title-font">
                    {{ $title['before'] }}<span class="text-primary-custom">{{ $title['highlight'] }}</span>
                </h2>
                <div class="a-brand-divider mx-auto mt-3"></div>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($tools as $tool)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="m-tool-card p-4 d-flex flex-column align-items-center text-center">
                        <div class="m-tool-card__icon-wrapper mb-3 d-flex align-items-center justify-content-center">
                            <img src="{{ $tool['icon'] }}" alt="{{ $tool['alt'] }}" class="a-tool-icon" loading="lazy">
                        </div>
                        <span class="a-tool-name text-white text-uppercase text-secondary-font">{{ $tool['name'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
