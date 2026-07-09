<!-- ==========================================================
     Top Navbar
=========================================================== -->

<nav class="topbar d-flex justify-content-between align-items-center">

    <h4 class="m-0">

        Super Admin Dashboard

    </h4>

    <div>

        Welcome,

        <strong>{{ Auth::user()->name }}</strong>

        <br>

<small class="text-muted">

Role :
{{ ucwords(str_replace('_',' ',Auth::user()->role)) }}

</small>


    </div>

</nav>