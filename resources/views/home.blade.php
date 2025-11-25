@extends('template.app')

@section('content')
    {{-- Notifikasi Login / Logout --}}
    @if (Session::get('success'))
        <div class="alert alert-success w-100">
            {{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif

    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">{{ Session::get('logout') }}</div>
    @endif

    {{-- Dropdown Lokasi --}}
    <div class="dropdown mb-3">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-location-dot me-2"></i>Bogor
        </button>
        <ul class="dropdown-menu w-100">
            <li><a class="dropdown-item" href="#">Bogor</a></li>
            <li><a class="dropdown-item" href="#">Jakarta</a></li>
            <li><a class="dropdown-item" href="#">Bandung</a></li>
        </ul>
    </div>

    {{-- Carousel --}}
    <div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel">
        {{-- Indicators --}}
        <div class="carousel-indicators">
            @for ($i = 0; $i < 4; $i++)
                <button type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide-to="{{ $i }}"
                    class="{{ $i == 0 ? 'active' : '' }}" aria-current="{{ $i == 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $i + 1 }}"></button>
            @endfor
        </div>

        {{-- Carousel Items --}}
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="http://asset.tix.id/microsite_v2/c0ca475a-7eeb-44c4-b556-8adf89af790c.jpeg" class="d-block w-100"
                    alt="Slide 1" />
            </div>
            <div class="carousel-item">
                <img src="https://assets.tix.id/tix-movie/microsite_v2/6ad19a16-eef4-45be-8671-4100755637f5.webp"
                    class="d-block w-100" alt="Slide 2" />
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/d2b394a8-caae-4e0b-b455-7fdb2139ec29.webp" class="d-block w-100"
                    alt="Slide 3" />
            </div>
            <div class="carousel-item">
                <img src="http://asset.tix.id/microsite_v2/5e2383b7-04be-4e11-99fd-02c45d7946c7.webp" class="d-block w-100"
                    alt="Slide 4" />
            </div>
        </div>

        {{-- Controls --}}
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    {{-- Section: Sedang Tayang --}}
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5><i class="fa-solid fa-clapperboard"></i> Sedang Tayang</h5>
            <a href="{{ route('home.movies.active') }}" class="btn btn-warning rounded-pill">Semua Film</a>
        </div>

        <div class="d-flex gap-2 my-3">
            <a href="#" class="btn btn-outline-primary rounded-pill px-2 py-1"><small>Semua Film</small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill px-2 py-1"><small>XXI</small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill px-2 py-1"><small>CGV</small></a>
            <a href="#" class="btn btn-outline-primary rounded-pill px-2 py-1"><small>Cinepolis</small></a>
        </div>

        {{-- Daftar Film --}}
        <div class="d-flex justify-content-center flex-wrap gap-4">
            @foreach ($movies as $movie)
                <div class="card" style="width: 13rem;">
                    <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top"
                        alt="{{ $movie->title }}" style="height: 300px; object-fit: cover;" />
                    <div class="card-body p-0">
                        <p class="card-text text-center bg-primary py-2 mb-0">
                            <a href="{{ route('schedules.detail', ['movie_id' => $movie->id]) }}" class="text-warning text-decoration-none">
                                <b>Beli Tiket</b>
                            </a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-body-tertiary text-center text-lg-start mt-4">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2025 Copyright:
            <a class="text-body" href="#">TixID</a>
        </div>
    </footer>
@endsection
