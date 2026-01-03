<div class="sidebar  col-md-2 col-lg-2 p-0 bg-white ">
    <div class="offcanvas-md offcanvas-end bg-body-dark" tabindex="-1" id="sidebarMenu"
        aria-labelledby="sidebarMenuLabel">
        <div class="offcanvas-header bg-dark ">
            <h5 class="offcanvas-title fw-bold text-light" id="sidebarMenuLabel">WAREHOUSE</h5>
            <button type="button" class="btn-close bg-danger" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"
                aria-label="Close"></button>
        </div>

        <div class="offcanvas-body flex-column p-0" style="height: 550px;">



            <div class="b-example-divider b-example-vr"></div>

            <div class="flex-shrink-0 p-3 pe-2 bg-white" style="width: 210px;">

                <ul class="nav-item dropdown mt-3 border-bottom">
                    <a class="nav-link fw-medium text-black pb-3">
                        <i class="bi bi-person-fill"></i>
                        @auth
                            {{-- <span>Welcome,</span> --}}
                            {{ ucfirst(auth()->user()->name) }}
                        @endauth
                    </a>
                </ul>
                <ul class="list-unstyled ps-0">

                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                            data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="false">
                            Home
                        </button>
                        <div class="collapse" id="home-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                        href="/dashboard"><i class="bi bi-clipboard2-data-fill"></i>Dashboard</a></li>

                            </ul>
                        </div>
                    </li>


                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                            data-bs-toggle="collapse" data-bs-target="#dashboard-collapse" aria-expanded="false">
                            Report
                        </button>
                        <div class="collapse" id="dashboard-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                        href="/custdashboard/customer"><i
                                            class="bi bi-people-fill mb-1"></i>Customer</a></li>
                                <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                        href="/model/model"><i class="bi bi-database-fill-gear mb-1"></i>
                                        Model</a></li>
                                @if (auth()->user()->role == 'admin')
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/part/part-board"> <i
                                                class="bi bi-file-earmark-text-fill mb-1"></i>Part</a></li>
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/subpart/subpart-board"><i
                                                class="bi bi-diagram-2-fill"></i></i></i>Subpart</a></li>
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/bom/bom-board"> <i class="bi bi-file-earmark-text-fill mb-1"></i>BOM</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/proses/board"><i class="bi bi-recycle mb-1"></i>Proses (BOM)</a></li>
                                @endif
                                @if (auth()->user()->role == 'users')
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/bom/bom-board"> <i class="bi bi-file-earmark-text-fill mb-1"></i>BOM</a>
                                    </li>
                                    <li class="nav-item"><a class="nav-link  d-flex fw-normal align-items-center gap-2"
                                            href="/proses/board"><i class="bi bi-recycle mb-1"></i>Proses (BOM)</a></li>
                                @endif
                            </ul>
                        </div>
                    </li>
                    <li class="border-top my-3"></li>
                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed"
                            data-bs-toggle="collapse" data-bs-target="#account-collapse" aria-expanded="false">
                            Account
                        </button>
                        <div class="collapse" id="account-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                                @if (auth()->user()->role == 'admin')
                                    <li>
                                        <a class="nav-link d-flex fw-normal align-items-center gap-2" href="user/userlogin">
                                            <i class="bi bi-person-fill-add mb-1"></i>
                                            Tambah Akun
                                        </a>
                                    </li>
                                @endif
                                <li class="ms-2">
                                    <form action="/logout" method="post">
                                        @csrf
                                        <button type="submit"
                                            class="nav-link d-flex fw-normal align-items-center ms-4 text-danger gap-2">
                                            <i class="bi bi-box-arrow-right pe-1"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>