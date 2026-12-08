<div class="navbar">
    <strong>Digital Library</strong>
    <div>
        <a href="{{ route('anggota.index') }}">Anggota</a>
        <a href="{{ route('buku.index') }}">Katalog Buku</a>
        <span class="navbar-user">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-nav">Logout</button>
        </form>
    </div>
</div>