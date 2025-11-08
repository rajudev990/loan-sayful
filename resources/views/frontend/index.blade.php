@extends('layouts.app')
@section('title')Construction @endsection


@section('content')

<!-- Banner -->
<section class="banner" id="home" data-aos="fade-up">
    <div class="banner-content">
        <h1>We Build Your Dreams</h1>
        <p>Quality construction services with trust and innovation</p>
        <a href="#new-products" class="btn btn-primary">
            Request a Quote
        </a>
    </div>
</section>


<!-- About Section -->
<section id="about" class="py-5" data-aos="fade-up">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5" data-aos="fade-down">
            <h1 class="text-uppercase text-dark fw-bold position-relative d-inline-block">
                About Us
                <span class="underline"></span>
            </h1>
        </div>

        <div class="row align-items-center">
            <!-- Left: Image -->
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="zoom-in">
                <img src="{{ asset('frontend') }}/assets/img/about1.jpg" alt="About Construction" class="img-fluid rounded-4 shadow">
            </div>

            <!-- Right: Content -->
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="fw-bold mb-3">We Build Dreams with Quality & Trust</h2>
                <p class="text-muted">
                    With years of experience in the construction industry, we specialize in delivering high-quality
                    residential, commercial, and industrial projects. Our expert team ensures innovative designs,
                    durable structures, and timely delivery to bring your vision into reality.
                </p>

                <!-- Highlights -->
                <div class="row mt-4 g-4">
                    <div class="col-4 text-center" data-aos="flip-up" data-aos-delay="100">
                        <div class="p-4 bg-light rounded shadow highlight-box">
                            <h3 class="text-primary fw-bold display-5">15+</h3>
                            <p class="mb-0 small">Years Experience</p>
                        </div>
                    </div>
                    <div class="col-4 text-center" data-aos="flip-up" data-aos-delay="200">
                        <div class="p-4 bg-light rounded shadow highlight-box">
                            <h3 class="text-primary fw-bold display-5">120+</h3>
                            <p class="mb-0 small">Projects Done</p>
                        </div>
                    </div>
                    <div class="col-4 text-center" data-aos="flip-up" data-aos-delay="300">
                        <div class="p-4 bg-light rounded shadow highlight-box">
                            <h3 class="text-primary fw-bold display-5">50+</h3>
                            <p class="mb-0 small">Expert Workers</p>
                        </div>
                    </div>
                </div>

                <!-- Button -->
                <a href="#contact" class="btn btn-quote mt-4" data-aos="zoom-in" data-aos-delay="400">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- About Section end  -->


<!-- Services Section -->
<section class="Services py-5" id="services" style="background:#f8fbff;" data-aos="fade-right">
    <div class="container">

        <!-- Header -->
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="fw-bold mb-3"
                style="color:#222; text-transform:uppercase; letter-spacing:2px; border-bottom:3px solid #0dcaf0; display:inline-block; padding-bottom:5px;">
                Our Services
            </h1>
            <!-- <h4 class="fw-bold display-6">What We Do Best</h4>
                <p class="text-muted mx-auto" style="max-width:700px;">
                    From residential buildings to large infrastructure projects — we deliver high quality, safety and
                    timely completion.
                </p> -->
        </div>

        <!-- Services Grid -->
        <div class="row g-4  grid">
            <!-- Card 1 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-building"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Building Construction</h5>
                    <p class="text-muted small">Residential & commercial building construction with modern
                        techniques.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-wrench-adjustable"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Renovation & Remodeling</h5>
                    <p class="text-muted small">Interior & exterior remodeling to refresh your space.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-hammer"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Road & Bridge Works</h5>
                    <p class="text-muted small">Infrastructure projects — durable roads & bridges built to last.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="400">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-brush"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Interior Design</h5>
                    <p class="text-muted small">Creative interior solutions for homes and offices.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="500">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-hammer"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Maintenance & Repair</h5>
                    <p class="text-muted small">Regular maintenance and emergency repair services.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-sm-6 col-lg-4" data-aos="zoom-in" data-aos-delay="600">
                <div class="service-card-custom text-center p-4 rounded-4 shadow-sm h-100 bg-white">
                    <div class="icon-box mb-3">
                        <i class="bi bi-gear"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Project Management</h5>
                    <p class="text-muted small">End-to-end project management for smooth delivery.</p>
                    <!-- <a href="#services" class="btn btn-outline-primary btn-sm mt-2">Learn More</a> -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section end -->

<!-- Gallery Section -->
<section class=" gallery  py-5" id="gallery" style="background:#fff;" data-aos="fade-up">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5">
            <!-- <h6 class="text-primary fw-bold small-letter">Our Projects</h6> -->
            <h2 class="fw-bold display-6">Project Gallery</h2>

        </div>

        <!-- Gallery Grid -->
        <div class="row g-3">
            <!-- Image 1 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1503387762-592deb58ef4e" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services2.jpg"
                            class="img-fluid rounded-4" alt="Project 1">
                    </div>
                </a>
            </div>
            <!-- Image 2 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1581093588401-22d6363bda03" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services2.jpg" class="img-fluid rounded-4" alt="Project 2">
                    </div>
                </a>
            </div>
            <!-- Image 3 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1604014237744-7f07a74f49a0" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services1.jpg" class="img-fluid rounded-4" alt="Project 3">
                    </div>
                </a>
            </div>
            <!-- Image 4 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1529429617124-95b109e86a62" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services2.jpg" class="img-fluid rounded-4" alt="Project 4">
                    </div>
                </a>
            </div>
            <!-- Image 5 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1531834685032-c34bf0d84c77" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services4.jpg" class="img-fluid rounded-4" alt="Project 5">
                    </div>
                </a>
            </div>
            <!-- Image 6 -->
            <div class="col-sm-6 col-lg-4">
                <a href="https://images.unsplash.com/photo-1503389152951-9f343605f61c" data-bs-toggle="modal"
                    data-bs-target="#galleryModal">
                    <div class="gallery-item">
                        <img src="{{ asset('frontend') }}/assets/img/services3.jpg" class="img-fluid rounded-4" alt="Project 6">
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Modal for Lightbox -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark">
            <div class="modal-body p-0">
                <img id="modalImage" src="{{ asset('frontend') }}/" class="w-100 rounded-3">
            </div>
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    </div>
</div>
<!-- Gallery Section end -->



<!-- Contact Section -->
<section id="contact" class="contact-section py-5" data-aos="zoom-in">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title fw-bold">Get in Touch</h2>
                <p class="text-muted">
                    We would love to hear from you! Send us a message or find us at our office.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Contact Form -->
            <div class="col-lg-6">
                <div class="contact-card p-4 shadow-sm rounded-4 bg-white h-100">
                    <h4 class="mb-4">Send Us a Message</h4>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control form-control-lg" id="name" placeholder="John Doe"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email"
                                placeholder="john@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control form-control-lg" id="subject"
                                placeholder="Subject" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control form-control-lg" id="message" rows="5"
                                placeholder="Your message..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->


            <div class="col-lg-6">
                <div class="contact-info p-4 shadow-sm rounded-4 bg-white h-100">
                    <h4 class="mb-4">Contact Information</h4>

                    <p><span class="icon-circle"><i class="fas fa-map-marker-alt"></i></span> Nexabyte,
                        Dhaka, Bangladesh</p>
                    <p><span class="icon-circle"><i class="fas fa-phone-alt"></i></span> +880 1729 345196</p>
                    <p><span class="icon-circle"><i class="fas fa-envelope"></i></span> support@example.com</p>
                    <p><span class="icon-circle"><i class="fas fa-clock"></i></span> Mon – Fri: 9:00 AM – 6:00 PM
                    </p>

                    <div class="mt-4">
                        <h5>Find Us on Map</h5>
                        <div class="map-placeholder mt-2 rounded-4 overflow-hidden shadow-sm">
                            <iframe src="{{ asset('frontend') }}/https://maps.google.com/maps?q=dhaka&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                width="100%" height="250" style="border:0;" allowfullscreen=""
                                loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection