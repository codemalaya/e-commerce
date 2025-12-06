@extends('layouts.app')

@section('content')
    @include('partials.navbar')
    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5 col-12">
                    <div class="ratio ratio-1x1">
                        <img src="{{ asset('assets/images/product/product.jpg') }}" alt=""
                            class="img-fluid object-fit-cover rounded">
                    </div>
                </div>
                <div class="col-md-7 col-12">
                    <span class="badge bg-primary mb-2">Sneakers</span>
                    <a href="/detail" class="text-decoration-none mb-1">
                        <h1>Snickers Off-White 2024</h1>
                    </a>
                    <p class="mb-2">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi, iusto explicabo ut
                        accusantium fuga debitis dicta quos commodi beatae quas.</p>
                    <p class="mb-2">
                        <i class="ti ti-star text-warning"></i>
                        <i class="ti ti-star text-warning"></i>
                        <i class="ti ti-star text-warning"></i>
                        <i class="ti ti-star text-warning"></i>
                        4/5
                    </p>
                    <h2 class="text-danger fw-bold">Rp. 100.000</h2>

                    <div class="d-flex gap-2 mt-3">
                        <a href="/" class="btn btn-primary">Beli Sekarang</a>
                        <a href="/" class="btn btn-warning">Tambah ke Keranjang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
