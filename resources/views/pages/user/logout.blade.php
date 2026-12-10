<div>
    <section class="w-80">
        <p>Logout</p>
        <h1>Sign Out</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="main-button" type="submit">Log Out</button>
        </form>
    </section>
</div>
