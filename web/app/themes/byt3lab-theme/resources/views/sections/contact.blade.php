<section class="o-contact-section o-contact-section--light pt-5 position-relative">
    <div class="container py-md-4">

        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="a-title a-title-section text-uppercase mb-3">
                    {!! $title !!}
                </h2>
                <p class="a-section-subtitle mx-auto">{{ $subtitle }}</p>
                <div class="a-title-separator mx-auto"></div>
            </div>
        </div>

        <div class="row g-4 lg-g-5">
            <div class="col-lg-5 pe-lg-4">
                <div class="m-contact-details">
                    <h3 class="a-title a-title-details text-uppercase mb-4">Contact Details</h3>
                    <p class="a-details-text mb-4">{{ $description }}</p>

                    <ul class="list-unstyled a-info-list mb-4">
                        @foreach($infos as $info)
                            <li class="d-flex align-items-center mb-3">
                                <span class="a-info-icon d-flex align-items-center justify-content-center me-3">
                                    {!! $info['icon'] !!}
                                </span>
                                <span class="a-info-value">{{ $info['value'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="m-social-links d-flex gap-2">
                        @foreach($socials as $social)
                            <a href="{{ $social['url'] }}" class="a-social-icon d-flex align-items-center justify-content-center" aria-label="{{ $social['name'] }}">
                                {!! $social['icon'] !!}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                {{-- L'attribut action="#" sera remplacé par l'URL de traitement du formulaire --}}
                <form class="m-contact-form p-4 p-md-5 rounded-3" data-contact-form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control a-input" id="userName" name="name" placeholder="Your Name" required>
                                <label for="userName" class="a-label">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control a-input" id="userEmail" name="email" placeholder="Your Email" required>
                                <label for="userEmail" class="a-label">Your Email</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control a-input" id="formSubject" name="subject" placeholder="Subject" required>
                                <label for="formSubject" class="a-label">Subject</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control a-input a-textarea" id="formMessage" name="message" placeholder="Message" style="height: 150px" required></textarea>
                                <label for="formMessage" class="a-label">Message</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn a-button a-button--primary-futurist w-100 text-uppercase fw-bold py-3 shadow">
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
