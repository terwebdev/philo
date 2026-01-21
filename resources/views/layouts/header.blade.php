<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('report') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('images/dashboard-logo.png') }}">
        </a>
    </div>
    <!-- End Logo -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">

            {{-- <li class="nav-item pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="{{ route('dashboard')}}">
                    <span class="d-none d-md-block ps-2"> Dashboard Progress</span>
                </a>
            </li> --}}


            {{-- <li class="nav-item pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="{{ route('report')}}">
                    <span class="d-none d-md-block ps-2"> Report </span>
                </a>
            </li> --}}


            @auth
                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->username }}</span>
                    </a>
                   
                    <!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

                        <li class="dropdown-header">
                            <h6>
                                {{ Auth::user()->username }}
                            </h6>
                        </li>
                        
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        @if ( $info['userLevel'] == 5 )
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.users') }}">
                                    Users Management
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                        @endif

                        <li>
                            <a class="dropdown-item" href="{{ route('report') }}">
                               Report
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}" 
                                onclick="
                                event.preventDefault();
                                document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </a>
                        </li>

                    </ul>
                </li>

            @endauth

            {{-- แสดงผลเมื่อยังไม่ได้ Login (Guest) --}}
            @guest
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">เข้าสู่ระบบ</a>
                </li>
            @endguest


            <!-- End Profile Nav -->
        </ul>
    </nav>
    <!-- End Icons Navigation -->

</header>
<!-- End Header -->