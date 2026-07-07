<nav class="navbar navbar-light bg-white shadow-sm rounded mt-3">

    <div class="container-fluid">

        <span class="navbar-brand mb-0 h4">

            Dashboard

        </span>

        <div>

            Welcome,

            {{ Auth::user()->name ?? 'Guest' }}

        </div>

    </div>

</nav>
