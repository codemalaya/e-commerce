<div class="sticky-top">
    <nav class="navbar navbar-expand-lg bg-body-tertiary" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="/">e-commerce</a>
            <button class="navbar-toggler rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                </ul>
                <span class="navbar-text">
                    <a href="#" class="pc-head-link btn" data-pc-toggle="theme" aria-label="Toggle theme">
                        <i class="ti ti-sun theme-mode-sun" data-pc-theme-icon="light"></i>
                        <i class="ti ti-moon theme-mode-moon d-none" data-pc-theme-icon="dark"></i>
                    </a>
                    <a href="/login" class="btn btn-primary text-white">Masuk</a>
                </span>
            </div>
        </div>
    </nav>
</div>

@push('scripts')
    <script>
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                navbar.classList.add('shadow-sm');
            } else {
                navbar.classList.remove('shadow-sm');
            }
        });
    </script>
@endpush
