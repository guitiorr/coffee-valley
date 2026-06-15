<nav class="navbar navbar-expand-md navbar-light bg-light border-bottom mb-4">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">Coffee Valley</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('upload') ? 'active fw-bold' : '' }}" href="{{ route('upload') }}">Upload</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog') ? 'active fw-bold' : '' }}" href="{{ route('catalog') }}">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('order.status') ? 'active fw-bold' : '' }}" href="#">Order Status</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('distributors') ? 'active fw-bold' : '' }}" href="{{ route('distributors') }}">Distributors</a>
                </li>
            </ul>

            <form action="{{ route('logout') }}" method="POST" class="d-flex m-0">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>

    </div>
</nav>
