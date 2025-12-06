@extends('layouts.app')

@section('content')
    @include('partials.navbar')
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
