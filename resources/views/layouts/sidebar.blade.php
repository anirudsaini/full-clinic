<!-- ==========================================================
     Full Clinic HMS
     Super Admin Sidebar
=========================================================== -->

<div class="sidebar d-flex flex-column">

    <!-- Logo -->
    <div class="logo">

        FULL CLINIC

    </div>

    <!-- Navigation -->
    <ul class="nav flex-column mt-3">

        <!-- Dashboard -->
        <li class="nav-item">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </a>

        </li>

        <!-- Doctors -->
        <li class="nav-item">

            <a class="nav-link"
               data-bs-toggle="collapse"
               href="#doctorMenu"
               role="button">

                <i class="bi bi-person-badge"></i>

                Doctors

            </a>

            <div class="collapse" id="doctorMenu">

                <ul class="nav flex-column ms-3">

                    <li class="nav-item">

                        <a href="{{ route('doctors.index') }}"
                           class="nav-link">

                            Doctor List

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('doctors.create') }}"
                           class="nav-link">

                            Add Doctor

                        </a>

                    </li>

                </ul>

            </div>

        </li>

        <!-- Front Desk -->
        <li class="nav-item">

            <a class="nav-link"
               data-bs-toggle="collapse"
               href="#frontDeskMenu"
               role="button">

                <i class="bi bi-person-workspace"></i>

                Front Desk

            </a>

            <div class="collapse" id="frontDeskMenu">

                <ul class="nav flex-column ms-3">

                    <li class="nav-item">

                        <a href="{{ route('front-desks.index') }}"
                           class="nav-link">

                            Front Desk List

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('front-desks.create') }}"
                           class="nav-link">

                            Add Front Desk

                        </a>

                    </li>

                </ul>

            </div>

        </li>

        <!-- Profile -->
        <li class="nav-item">

            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                <i class="bi bi-person-circle"></i>

                Profile

            </a>

        </li>

        <!-- Logout -->
        <li class="nav-item">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="nav-link border-0 bg-transparent text-white w-100 text-start"
                    onclick="return confirm('Are you sure you want to logout?')">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </li>

    </ul>

    <!-- Footer -->
    <div class="mt-auto text-center text-white p-3">

        <small>

            Full Clinic HMS

            <br>

            Version 1.0

        </small>

    </div>

</div>