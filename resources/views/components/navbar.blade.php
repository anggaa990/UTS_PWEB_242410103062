<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🍴 Restoku</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard', ['username' => request()->query('username')]) }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('profile', ['username' => request()->query('username')]) }}">Profile</a></li>
            </ul>
        </div>
    </div>
</nav>
