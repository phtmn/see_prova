<header class="navbar navbar-expand-lg fixed-top">
    {{-- <div class="container"><a class="navbar-brand pe-sm-3" href="{{route('home.index')}}" ><span class="text-primary flex-shrink-0 me-2"> --}}
    <div class="container"><a class="navbar-brand pe-sm-3" ><span class="text-primary flex-shrink-0 me-2"> 
    <img class="d-block  mb-2" src="{{ asset('assets/img/logo.png') }}" width="150"></span></a>
         <div class="form-check form-switch mode-switch order-lg-2 me-3 me-lg-4 ms-auto" data-bs-toggle="mode">
            <input class="form-check-input" type="checkbox" id="theme-mode">
            <label class="form-check-label" for="theme-mode"><i class="ai-sun fs-lg"></i></label>
            <label class="form-check-label" for="theme-mode"><i class="ai-moon fs-lg"></i></label>
        </div> 
      <!-- 
        <div class="dropdown nav d-none d-sm-block order-lg-3">  
       <div class=" nav d-none d-sm-block order-lg-3"> 
            <a class="nav-link d-flex align-items-center p-0"  data-bs-toggle="dropdown" aria-expanded="false">
                <img class="border rounded-circle" src='{{ Auth::user()->profile?->avatar ? Storage::url(Auth::user()->profile->avatar) : asset("assets/img/u2.png") }}' width="58" alt="{{ Auth::user()->name ?? ' '}}">
                <div class="ps-2">
                    
                  
                </div>
                
            </a>
      <div class="dropdown-menu dropdown-menu-end my-1">
                <h6 class="dropdown-header fs-xs fw-medium text-muted text-uppercase pb-1">Minha Conta</h6>
                <a class="dropdown-item" href="{{route('profile.edit')}}"><i class="ai-user fs-lg opacity-70 me-2"></i>Perfil</a>

                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a class="dropdown-item" href="{{route('logout')}}" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        <i class="ai-logout fs-lg opacity-70 me-2"></i>
                        Sair
                    </a>
                </form>
            </div>  
        </div>
-->

          
       <nav class="collapse navbar-collapse" id="navbarNav">
           <ul class="navbar-nav navbar-nav-scroll me-auto" style="--ar-scroll-height: 520px;">
                
               
                {{--<li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle " href="#" data-bs-toggle="dropdown" aria-expanded="false"> Pesquisar</a>
                  <div class="dropdown-menu overflow-hidden p-0">
                    <div class="d-lg-flex">
                      <div class="mega-dropdown-column pt-1 pt-lg-3 pb-lg-4">
                        <ul class="list-unstyled mb-0">
                          <li>
                            <a class="dropdown-item" href="">Bens</a>                          
                          </li>
                          <li>
                            <a class="dropdown-item" href="landing-mobile-app-showcase.html">Contas</a>                           
                          </li>
                          <li>
                            <a class="dropdown-item" href="landing-product.html">Pontos de Coleta</a>                           
                          </li>                                               
                        </ul>
                      </div>
                    </div>
                  </div>
                </li> --}}
            </ul>
        </nav>  
    </div>


</header>