<aside class="col-lg-3 pe-lg-4 pe-xl-5 mt-n3">
    <div class="position-lg-sticky top-0">
        <div class="d-none d-lg-block" style="padding-top: 105px;"></div>
        <div class="offcanvas-lg offcanvas-start" id="sidebarAccount">
            <button class="btn-close position-absolute top-0 end-0 mt-3 me-3 d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#sidebarAccount"></button>
            <div class="offcanvas-body">
                <div class="pb-2 pb-lg-0 mb-4 mb-lg-5">

                    <a href="{{route('profile.edit')}}">
                        <img class="d-block rounded-circle mb-2"
                            src='{{ Auth::user()->profile?->avatar ? Storage::url(Auth::user()->profile->avatar) : asset("assets/img/u2.png") }}'
                            style="width: 85px; height: 85px;   "
                            alt="{{ Auth::user()->name ?? ' '}}">
                    </a>


                    
                </div>

                <nav class="nav flex-column pb-2 pb-lg-4 mb-3">

                    <a class="nav-link fw-semibold py-2 px-0 border-bottom border-2 border-primary " href="{{ route('answerkey.index') }}">
                        Gabarito
                    </a>



                </nav>
                <nav class="nav flex-column">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="nav-link fw-semibold py-2 px-0" href="{{route('logout')}}" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                            <i class="ai-logout fs-5 opacity-60 me-2"></i>Sair
                        </a>
                    </form>
                </nav>
            </div>
        </div>
    </div>
</aside>