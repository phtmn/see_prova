 <!-- Sidebar (offcanvas on sreens < 992px)-->
 <aside class="col-lg-3 pe-lg-4 pe-xl-5 mt-n3">
     <div class="position-lg-sticky top-0">
         <div class="d-none d-lg-block" style="padding-top: 105px;"></div>
         <div class="offcanvas-lg offcanvas-start" id="sidebarAccount">
             <button class="btn-close position-absolute top-0 end-0 mt-3 me-3 d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#sidebarAccount"></button>
             <div class="offcanvas-body">

                 <nav class="nav flex-column pb-2 pb-lg-4 mb-3">
                     <h4 class="fs-xs fw-medium text-muted text-uppercase pb-1 mb-2">
                         <div class="form-check form-switch mode-switch order-lg-2 me-3 me-lg-4 ms-auto" data-bs-toggle="mode">
                             <input class="form-check-input" type="checkbox" id="theme-mode">
                             <label class="form-check-label" for="theme-mode"><i class="ai-sun fs-lg"></i></label>
                             <label class="form-check-label" for="theme-mode"><i class="ai-moon fs-lg"></i></label>
                         </div>
                     </h4>
                     <hr>

                     <a class="{{ (\Request::route()->getName() == 'SAdmin.home.index') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}" href="{{ route('SAdmin.home.index')}}">
                         <i class="ai-home fs-5 opacity-60 me-2"></i>{{ __('Home') }}
                     </a>
                     <a class="{{ (\Request::route()->getName() == 'SAdmin.investor.index') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}
                  {{ (\Request::route()->getName() == 'SAdmin.investor.create') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}
                  {{ (\Request::route()->getName() == 'SAdmin.investor.edit') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}" href="{{ route('SAdmin.investor.index') }}">
                         <i class="ai-user-group fs-5 opacity-60 me-2"></i>Investidores
                     </a>
                     <a class=" {{ (\Request::route()->getName() == 'SAdmin.goods.index') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}
                  {{ (\Request::route()->getName() == 'SAdmin.goods.create') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}
                  {{ (\Request::route()->getName() == 'SAdmin.goods.edit') ? 'nav-link fw-semibold py-2 px-0 active' : 'nav-link fw-semibold py-2 px-0' }}" href="{{ route('SAdmin.goods.index') }}">
                         <i class="ai-dollar fs-5 opacity-60 me-2"></i>Bens
                     </a>
                     <a class="nav-link fw-semibold py-2 px-0 " href="#">
                         <i class="ai-wallet fs-5 opacity-60 me-2"></i>Troquin
                     </a>

                 </nav>
             </div>
         </div>
     </div>
 </aside>