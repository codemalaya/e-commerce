@extends('layouts.app')

@section('content')
    @include('partials.navbar')

    {{-- promo --}}
    <section class="py-5">
        <div class="container">
            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner rounded">
                    <div class="carousel-item active">
                        <div class="ratio ratio-21x9">
                            <img src="{{ asset('assets/placeholder/danger.png') }}" class="d-block w-100 object-fit-cover">
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="ratio ratio-21x9">
                            <img src="{{ asset('assets/placeholder/primary.png') }}" class="d-block w-100 object-fit-cover">
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="ratio ratio-21x9">
                            <img src="{{ asset('assets/placeholder/warning.png') }}" class="d-block w-100 object-fit-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- produk terlaris --}}
    <section class="py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-3">
                <div>
                    <h1 class="fw-bold">Produk terlaris</h1>
                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, beatae.</p>
                </div>
                <div>
                    <a href="" class="btn btn-primary">Lihat semua</a>
                </div>
            </div>
            @include('pages.public.product._recomendation')
        </div>
    </section>

    {{-- semua produk --}}
    <section class="py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-3">
                <div>
                    <h1 class="fw-bold">Semua produk</h1>
                    <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Id, beatae.</p>
                </div>
                <div>
                    <a href="" class="btn btn-primary">Lihat semua</a>
                </div>
            </div>
            @include('pages.public.product._list')
        </div>
    </section>
@endsection
