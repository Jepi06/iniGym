<div class="d-flex flex-column flex-shrink-0 p-3 text-bg-dark"
     style="width: 260px; min-height: 100vh;">
    
    <a href="/admin/dashboard"
       class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-5 fw-bold">🛠 Admin Panel</span>
    </a>

    <hr>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="/admin/dashboard"
               class="nav-link text-white {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
        </li>

        <li>
            <a href="/admin/users"
               class="nav-link text-white">
                👥 Users
            </a>
        </li>

        <li>
            <a href="/admin/memberships"
               class="nav-link text-white">
                💳 Membership
            </a>
        </li>

        <li>
            <a href="/admin/packages"
               class="nav-link text-white">
                📦 Paket
            </a>
        </li>
    </ul>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-light w-100">
            🚪 Logout
        </button>
    </form>
</div>
