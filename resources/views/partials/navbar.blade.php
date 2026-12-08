<div class="navbar">
    <strong><a href="{{ route('dashboard') }}" style="color: inherit; text-decoration: none;">Digital Library</a></strong>
    <div>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('anggota.index') }}">Anggota</a>
        @endif
        <a href="{{ route('buku.index') }}">Katalog Buku</a>
        <span class="navbar-user">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-nav">Logout</button>
        </form>
    </div>
</div>