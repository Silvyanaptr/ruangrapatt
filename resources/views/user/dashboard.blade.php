<h1>Dashboard User</h1>
<p>Selamat datang, {{ Auth::user()->name }} (User Biasa).</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>