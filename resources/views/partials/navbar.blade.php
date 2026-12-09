<div class="navbar">
    <strong class="navbar-brand">
        <a href="{{ route('dashboard') }}">Digital Library</a>
    </strong>
    <div>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('anggota.index') }}">Anggota</a>
            <a href="{{ route('penerbit.index') }}">Penerbit</a>
            <a href="{{ route('ruangan.index') }}">Ruangan</a>
        @else
            <a href="{{ route('ruangan.index') }}">Fasilitas</a>
            <a href="{{ route('peminjaman-ruangan.index') }}">Peminjaman Saya</a>
        @endif
        <a href="{{ route('buku.index') }}">Katalog Buku</a>
        <span class="navbar-user">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-nav">Logout</button>
        </form>
    </div>
</div>