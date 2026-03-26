@extends('layouts.frontend')

@section('content')

{{-- ══════════════════════════════════════════════
     SEARCH FILTER BAR
══════════════════════════════════════════════ --}}
<div class="search-bar-section">
    <div class="container">

        <div class="search-bar-card">
            <div class="search-bar-title">
                <span class="search-icon">🔍</span>
                <span>Refine Your Search</span>
            </div>

            <form method="GET" action="{{ route('search') }}">
                <div class="row g-2 align-items-end">

                    <div class="col-md-2 col-6">
                        <label class="filter-label">Looking For</label>
                        <select name="gender" class="filter-input">
                            <option value="">Any</option>
                            <option value="Bride"  {{ request('gender')=='Bride'  ? 'selected' : '' }}>Bride</option>
                            <option value="Groom"  {{ request('gender')=='Groom'  ? 'selected' : '' }}>Groom</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="filter-label">Age From</label>
                        <input type="number" name="age_from" class="filter-input"
                               placeholder="e.g. 22" value="{{ request('age_from') }}" min="18" max="60">
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="filter-label">Age To</label>
                        <input type="number" name="age_to" class="filter-input"
                               placeholder="e.g. 35" value="{{ request('age_to') }}" min="18" max="60">
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="filter-label">State</label>
                        <select name="state" class="filter-input">
                            <option value="">All States</option>
                            <option value="MP"          {{ request('state')=='MP'          ? 'selected' : '' }}>Madhya Pradesh</option>
                            <option value="Gujarat"     {{ request('state')=='Gujarat'     ? 'selected' : '' }}>Gujarat</option>
                            <option value="Rajasthan"   {{ request('state')=='Rajasthan'   ? 'selected' : '' }}>Rajasthan</option>
                            <option value="Maharashtra" {{ request('state')=='Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="filter-label">City</label>
                        <select name="city" class="filter-input">
                            <option value="">All Cities</option>
                            <option value="Indore"    {{ request('city')=='Indore'    ? 'selected' : '' }}>Indore</option>
                            <option value="Ujjain"    {{ request('city')=='Ujjain'    ? 'selected' : '' }}>Ujjain</option>
                            <option value="Bhopal"    {{ request('city')=='Bhopal'    ? 'selected' : '' }}>Bhopal</option>
                            <option value="Ahmedabad" {{ request('city')=='Ahmedabad' ? 'selected' : '' }}>Ahmedabad</option>
                        </select>
                    </div>

                    <div class="col-md-2 col-12">
                        <button type="submit" class="btn-search-submit w-100">
                            🔍 Search
                        </button>
                    </div>

                </div>
            </form>
        </div>

    </div>
</div>

{{-- ══════════════════════════════════════════════
     RESULTS SECTION
══════════════════════════════════════════════ --}}
<section class="results-section">
    <div class="container">

        {{-- Results Header --}}
        <div class="results-header">
            <div>
                <h4 class="results-title">Search Results</h4>
                <p class="results-sub">Showing 8 profiles matching your criteria</p>
            </div>
            <div class="results-sort">
                <label class="filter-label mb-0 me-2">Sort by:</label>
                <select class="filter-input" style="width:auto;display:inline-block;">
                    <option>Newest First</option>
                    <option>Age: Low to High</option>
                    <option>Age: High to Low</option>
                </select>
            </div>
        </div>

        {{-- Profile Cards Grid --}}
        <div class="row g-4">

            @for($i = 1; $i <= 8; $i++)
            <div class="col-lg-6">
                <div class="profile-result-card">

                    {{-- Photo Column --}}
                    <div class="prc-photo-wrap">
                        <img src="https://randomuser.me/api/portraits/{{ $i % 2 ? 'men' : 'women' }}/{{ $i + 20 }}.jpg"
                             alt="Profile Photo" class="prc-photo">
                        <span class="prc-gender-badge">{{ $i % 2 ? '♂ Groom' : '♀ Bride' }}</span>
                        <span class="prc-id-badge">BV00{{ $i }}</span>
                    </div>

                    {{-- Details Column --}}
                    <div class="prc-details">

                        <div class="prc-name">
                            {{ $i % 2 ? 'Rahul' : 'Priya' }} Vaishnav
                            <span class="prc-verified">✔ Verified</span>
                        </div>

                        <div class="prc-meta-grid">
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">🎂</span>
                                <span>{{ rand(23, 32) }} Years</span>
                            </div>
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">📍</span>
                                <span>Indore, MP</span>
                            </div>
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">💼</span>
                                <span>Software Engineer</span>
                            </div>
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">🎓</span>
                                <span>B.Tech</span>
                            </div>
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">🙏</span>
                                <span>Bairagi Vaishnav</span>
                            </div>
                            <div class="prc-meta-item">
                                <span class="prc-meta-icon">📏</span>
                                <span>5'{{ rand(4,9) }}"</span>
                            </div>
                        </div>

                        <div class="prc-preference">
                            <span class="prc-pref-label">Partner Preference:</span>
                            Looking for an educated partner from the samaj with good values.
                        </div>

                        <div class="prc-actions">
                            <a href="{{ route('profile.view', $i) }}" class="btn-prc-view">View Profile</a>
                            <a href="#" class="btn-prc-interest">❤ Express Interest</a>
                            <a href="#" class="btn-prc-shortlist" title="Shortlist">🔖</a>
                        </div>

                    </div>
                </div>
            </div>
            @endfor

        </div>

        {{-- Pagination --}}
        <div class="custom-pagination">
            <a href="#" class="page-btn page-btn-nav">← Previous</a>
            <a href="#" class="page-btn page-btn-active">1</a>
            <a href="#" class="page-btn">2</a>
            <a href="#" class="page-btn">3</a>
            <span class="page-dots">…</span>
            <a href="#" class="page-btn">10</a>
            <a href="#" class="page-btn page-btn-nav">Next →</a>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════
     PAGE STYLES
══════════════════════════════════════════════ --}}
<style>
/* ── SEARCH BAR ──────────────────────────────── */
.search-bar-section {
    background: #fff;
    border-bottom: 3px solid #D4AF37;
    box-shadow: 0 4px 20px rgba(107,0,0,0.08);
    padding: 1.5rem 0;
    position: sticky;
    top: 78px;
    z-index: 100;
}
.search-bar-card { }
.search-bar-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: #6B0000;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
.filter-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: #6B4C3B;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 4px;
}
.filter-input {
    width: 100%;
    border: 1.5px solid rgba(212,175,55,0.4);
    border-radius: 8px;
    padding: 0.55rem 0.8rem;
    font-size: 0.88rem;
    color: #2C1A0E;
    background: #FFF8F0;
    transition: border-color 0.2s, box-shadow 0.2s;
    appearance: auto;
}
.filter-input:focus {
    outline: none;
    border-color: #D4AF37;
    box-shadow: 0 0 0 3px rgba(212,175,55,0.15);
    background: #fff;
}
.btn-search-submit {
    background: #6B0000;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 0.6rem 1rem;
    font-weight: 700;
    font-size: 0.9rem;
    cursor: pointer;
    transition: background 0.2s;
    font-family: 'Lato', sans-serif;
}
.btn-search-submit:hover { background: #8B0000; }

/* ── RESULTS SECTION ─────────────────────────── */
.results-section { padding: 2.5rem 0 4rem; background: #FFF8F0; }
.results-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.75rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid rgba(212,175,55,0.3);
}
.results-title {
    font-family: 'Playfair Display', serif;
    color: #6B0000;
    font-size: 1.6rem;
    margin: 0 0 0.2rem;
}
.results-sub { color: #6B4C3B; font-size: 0.88rem; margin: 0; }
.results-sort { display: flex; align-items: center; }

/* ── PROFILE RESULT CARD ─────────────────────── */
.profile-result-card {
    background: #fff;
    border: 1px solid rgba(212,175,55,0.3);
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 4px 20px rgba(107,0,0,0.08);
    transition: transform 0.25s, box-shadow 0.25s;
    height: 100%;
}
.profile-result-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 36px rgba(107,0,0,0.14);
}

/* Photo */
.prc-photo-wrap {
    width: 155px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}
.prc-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s;
}
.profile-result-card:hover .prc-photo { transform: scale(1.05); }
.prc-gender-badge {
    position: absolute;
    top: 10px; left: 0;
    background: #6B0000;
    color: #D4AF37;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 3px 10px 3px 8px;
    border-radius: 0 12px 12px 0;
    letter-spacing: 0.3px;
}
.prc-id-badge {
    position: absolute;
    bottom: 10px; left: 0; right: 0;
    text-align: center;
    background: rgba(0,0,0,0.55);
    color: #D4AF37;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px;
    letter-spacing: 0.5px;
}

/* Details */
.prc-details {
    flex: 1;
    padding: 1.1rem 1.2rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.prc-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: #6B0000;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.prc-verified {
    font-size: 0.7rem;
    background: #e8f5e9;
    color: #2e7d32;
    padding: 2px 8px;
    border-radius: 10px;
    font-family: 'Lato', sans-serif;
    font-weight: 700;
}
.prc-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px 8px;
}
.prc-meta-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.82rem;
    color: #6B4C3B;
}
.prc-meta-icon { font-size: 0.85rem; }
.prc-preference {
    background: #FBF3DC;
    border-left: 3px solid #D4AF37;
    border-radius: 0 6px 6px 0;
    padding: 0.45rem 0.75rem;
    font-size: 0.8rem;
    color: #6B4C3B;
    font-style: italic;
    line-height: 1.5;
}
.prc-pref-label {
    font-style: normal;
    font-weight: 700;
    color: #6B0000;
    display: block;
    font-size: 0.75rem;
    margin-bottom: 2px;
}
.prc-actions {
    display: flex;
    gap: 7px;
    align-items: center;
    margin-top: auto;
    flex-wrap: wrap;
}
.btn-prc-view {
    border: 1.5px solid #6B0000;
    color: #6B0000;
    border-radius: 20px;
    padding: 0.35rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    font-family: 'Lato', sans-serif;
}
.btn-prc-view:hover { background: #6B0000; color: #fff; }
.btn-prc-interest {
    background: #6B0000;
    color: #D4AF37;
    border: none;
    border-radius: 20px;
    padding: 0.38rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    font-family: 'Lato', sans-serif;
}
.btn-prc-interest:hover { background: #8B0000; color: #f0d060; }
.btn-prc-shortlist {
    width: 32px; height: 32px;
    border: 1.5px solid rgba(212,175,55,0.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.2s;
    flex-shrink: 0;
}
.btn-prc-shortlist:hover {
    background: #FBF3DC;
    border-color: #D4AF37;
}

/* ── PAGINATION ──────────────────────────────── */
.custom-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 3rem;
    flex-wrap: wrap;
}
.page-btn {
    min-width: 40px;
    height: 40px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid rgba(212,175,55,0.4);
    border-radius: 8px;
    color: #6B0000;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
    padding: 0 12px;
    transition: all 0.2s;
    font-family: 'Lato', sans-serif;
    background: #fff;
}
.page-btn:hover { background: #6B0000; color: #D4AF37; border-color: #6B0000; }
.page-btn-active { background: #6B0000 !important; color: #D4AF37 !important; border-color: #6B0000 !important; }
.page-btn-nav { padding: 0 16px; }
.page-dots { color: #6B4C3B; font-size: 1rem; padding: 0 4px; }

/* ── RESPONSIVE ──────────────────────────────── */
@media (max-width: 576px) {
    .prc-photo-wrap { width: 110px; }
    .prc-meta-grid { grid-template-columns: 1fr; }
    .search-bar-section { position: static; }
    .results-header { flex-direction: column; }
}
</style>

@endsection