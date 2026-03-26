@extends('layouts.frontend')

@section('content')

{{-- ══════════════════════════════════════════════
     HERO SLIDER
══════════════════════════════════════════════ --}}
<div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
    </div>

    <div class="carousel-inner">

        <div class="carousel-item active">
            <div class="hero" style="background-image:url('https://images.unsplash.com/photo-1606800052052-a08af7148866?q=80&w=2070');">
                <div class="overlay"></div>
                <div class="hero-content">
                    <h1>Bairagi <span class="gold">Vaishnav</span> Samaj<br>Matrimonial</h1>
                    <div class="hero-divider"></div>
                    <p>Find Your Perfect Life Partner Within the Community</p>
                    <a href="#" class="btn-hero-primary">Register Free</a>
                    <a href="{{ route('search') }}" class="btn-hero-outline">Browse Profiles</a>
                </div>
            </div>
        </div>

        <div class="carousel-item">
            <div class="hero" style="background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070');">
                <div class="overlay"></div>
                <div class="hero-content">
                    <h1>Thousands of <span class="gold">Verified</span><br>Profiles Await</h1>
                    <div class="hero-divider"></div>
                    <p>Trusted by Families Across India Since 2010</p>
                    <a href="#" class="btn-hero-primary">Join Today</a>
                    <a href="#profiles" class="btn-hero-outline">View Profiles</a>
                </div>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

{{-- ══════════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════════ --}}
<div class="stats-bar">
    <div class="container">
        <div class="row text-center g-0">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">5,200+</span>
                    <span class="stat-label">Registered Profiles</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">1,800+</span>
                    <span class="stat-label">Successful Matches</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">15+</span>
                    <span class="stat-label">States Covered</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Free Registration</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     SEARCH BOX
══════════════════════════════════════════════ --}}
<div class="search-section py-5">
    <div class="container">
        <div class="search-card">
            <h4 class="text-center">🔍 Search Your Perfect Match</h4>
            <p class="text-center text-muted mb-4" style="font-size:0.9rem;">Filter by age, location and more</p>

            <form method="GET" action="{{ route('search') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-2 col-6">
                        <label class="form-label" style="font-size:0.8rem;font-weight:700;color:#6B4C3B;">Looking For</label>
                        <select name="gender" class="form-select">
                            <option value="">Any</option>
                            <option value="Bride">Bride</option>
                            <option value="Groom">Groom</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label" style="font-size:0.8rem;font-weight:700;color:#6B4C3B;">Age From</label>
                        <input type="number" name="age_from" class="form-control" placeholder="e.g. 22" min="18" max="60">
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label" style="font-size:0.8rem;font-weight:700;color:#6B4C3B;">Age To</label>
                        <input type="number" name="age_to" class="form-control" placeholder="e.g. 30" min="18" max="60">
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label" style="font-size:0.8rem;font-weight:700;color:#6B4C3B;">State</label>
                        <select name="state" class="form-select">
                            <option value="">All States</option>
                            <option>Madhya Pradesh</option>
                            <option>Gujarat</option>
                            <option>Rajasthan</option>
                            <option>Maharashtra</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label" style="font-size:0.8rem;font-weight:700;color:#6B4C3B;">City</label>
                        <select name="city" class="form-select">
                            <option value="">All Cities</option>
                            <option>Indore</option>
                            <option>Ujjain</option>
                            <option>Bhopal</option>
                            <option>Ahmedabad</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-12">
                        <button type="submit" class="btn-search">🔍 Search Now</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     LATEST PROFILES
══════════════════════════════════════════════ --}}
<section class="profiles-section" id="profiles">
    <div class="container">

        <div class="section-header">
            <h3>Latest Bride &amp; Groom Profiles</h3>
            <p>Handpicked verified profiles from the Bairagi Vaishnav community</p>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4">
            @for($i = 1; $i <= 6; $i++)
            <div class="col-lg-4 col-md-6">
                <div class="profile-card">

                    <div class="profile-img-wrap">
                        <img src="https://randomuser.me/api/portraits/{{ $i % 2 ? 'men' : 'women' }}/{{ $i + 20 }}.jpg"
                             alt="{{ $i % 2 ? 'Groom' : 'Bride' }} Profile">
                        <span class="profile-badge">{{ $i % 2 ? '♂ Groom' : '♀ Bride' }}</span>
                    </div>

                    <div class="card-body">
                        <div class="profile-name">{{ $i % 2 ? 'Rahul' : 'Priya' }} Vaishnav</div>

                        <div class="profile-detail">
                            <span class="icon">🪪</span>
                            <span>Profile ID : BV00{{ $i }}</span>
                        </div>
                        <div class="profile-detail">
                            <span class="icon">🎂</span>
                            <span>{{ rand(23, 32) }} Years Old</span>
                        </div>
                        <div class="profile-detail">
                            <span class="icon">💼</span>
                            <span>Software Engineer</span>
                        </div>
                        <div class="profile-detail">
                            <span class="icon">📍</span>
                            <span>Indore, Madhya Pradesh</span>
                        </div>
                        <div class="profile-detail">
                            <span class="icon">🙏</span>
                            <span>Bairagi Vaishnav</span>
                        </div>

                        <div class="pref-box">
                            Looking for an educated partner from the samaj with good values.
                        </div>

                        <div class="card-actions">
                            <a href="#" class="btn-interest">❤ Express Interest</a>
                            <a href="{{ route('profile.view', $i) }}" class="btn-view-profile">View Profile</a>
                        </div>
                    </div>

                </div>
            </div>
            @endfor
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('search') }}" class="btn-cta">View All Profiles →</a>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════
     SUCCESS STORIES
══════════════════════════════════════════════ --}}
<section class="success-section">
    <div class="container">

        <div class="section-header">
            <h3>💑 Success Stories</h3>
            <p>Real couples who found their life partner through our platform</p>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4 mt-2">
            @for($i = 1; $i <= 3; $i++)
            <div class="col-md-4">
                <div class="success-card">
                    <img src="https://picsum.photos/500/300?random={{ $i }}" alt="Success Story {{ $i }}">
                    <div class="card-body">
                        <div class="hearts">♥ ♥ ♥</div>
                        <h5>Couple {{ $i }} — Married 202{{ $i + 2 }}</h5>
                        <p>"We found each other through Bairagi Vaishnav Matrimonial. Grateful to the samaj for this platform."</p>
                    </div>
                </div>
            </div>
            @endfor
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════════ --}}
<section class="testimonials-section">
    <div class="container">

        <div class="section-header">
            <h3>What Our Members Say</h3>
            <p>Trusted by thousands of families across India</p>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4 mt-2">

            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Very trusted matrimonial platform. We found a wonderful match for our daughter within 2 months.</p>
                    <div class="author">Sharma Family</div>
                    <div class="location">📍 Indore, MP</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Easy profile search and genuine profiles only. Highly recommended to all samaj members.</p>
                    <div class="author">Mahesh Ji Vaishnav</div>
                    <div class="location">📍 Ujjain, MP</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Best platform for our community. The team is very helpful and profiles are 100% verified.</p>
                    <div class="author">Indore Samaj Committee</div>
                    <div class="location">📍 Indore, MP</div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     CTA BANNER
══════════════════════════════════════════════ --}}
<section class="cta-section">
    <div class="container">
        <div class="ornament-divider">✦ ✦ ✦</div>
        <h2>Start Your Journey Today</h2>
        <p>Join thousands of Bairagi Vaishnav families who have found happiness through our platform</p>
        <a href="#" class="btn-cta">Register Free Now</a>
        <div class="ornament-divider mt-4">✦ ✦ ✦</div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     SAMAJ NEWS & EVENTS
══════════════════════════════════════════════ --}}
<section class="news-section">
    <div class="container">

        <div class="section-header">
            <h3>🪔 Samaj News &amp; Events</h3>
            <p>Stay connected with the latest community happenings</p>
            <div class="section-divider"></div>
        </div>

        <div class="row g-4 mt-2">

            <div class="col-md-4">
                <div class="news-card">
                    <div class="card-body">
                        <span class="news-tag">SAMMELAN</span>
                        <h5>Vaishnav Sammelan 2026</h5>
                        <p>Indore Annual Sammelan — largest gathering of the Bairagi Vaishnav community in Central India.</p>
                        <div class="news-date">📅 March 15, 2026 · Indore</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card">
                    <div class="card-body">
                        <span class="news-tag">COMMUNITY</span>
                        <h5>Mass Marriage Function</h5>
                        <p>Annual community wedding ceremony for samaj members. Register your family today.</p>
                        <div class="news-date">📅 April 20, 2026 · Ujjain</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="news-card">
                    <div class="card-body">
                        <span class="news-tag">YOUTH</span>
                        <h5>Youth Networking Meet</h5>
                        <p>Young Vaishnavs connect — a networking event for professionals and youth of the samaj.</p>
                        <div class="news-date">📅 May 5, 2026 · Bhopal</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     MEDIA GALLERY
══════════════════════════════════════════════ --}}
<section class="gallery-section">
    <div class="container">

        <div class="section-header">
            <h3>📸 Samaj Media Gallery</h3>
            <p>Moments from our community events and celebrations</p>
            <div class="section-divider"></div>
        </div>

        <div class="row g-3 mt-2">
            @for($i = 1; $i <= 8; $i++)
            <div class="col-lg-3 col-md-4 col-6">
                <div class="gallery-item">
                    <img src="https://picsum.photos/400/300?random={{ $i + 10 }}" alt="Sammelan {{ $i }}">
                    <div class="gallery-caption">Sammelan {{ $i }}</div>
                </div>
            </div>
            @endfor
        </div>

    </div>
</section>

@endsection