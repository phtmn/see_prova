@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><b>{{ $userShow->name }}, 
              {{ $userShow->profile->address_state}} 
              
              @if ($userShow->profile->address_state != ' ')
              {{ $userShow->profile->address_state}} 
      @else
      

      @endif
            
            </b></li>           
        </ol>
    </nav>
<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4  ">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-center">
      <div class="mb-4">
        <img class="border rounded-circle" src='{{ $userShow->profile?->avatar ? Storage::url($userShow->profile->avatar) : asset("assets/img/u2.png") }}' width="150" alt=" ">
      </div>
    </div>

    <ul class="nav nav-tabs justify-content-center" role="tablist">
      
      <li class="nav-item">
          <a class="btn btn-secondary btn-icon btn-sm " data-bs-placement="bottom" title="Bens" >         
          <div class=" text-dark ">{{ $goods->count() }} </div>

        </a>        
      </li>

      <li class="nav-item">
          <a class="btn btn-secondary btn-icon btn-sm " data-bs-placement="bottom" title="Contas" >
          <div class=" text-dark ">{{ $invites->count() }}</div>
        </a>        
      </li>

      <li class="nav-item">
          <a class="btn btn-secondary btn-icon btn-sm " data-bs-placement="bottom" title="Pontos de Coleta" >
          <div class=" text-dark ">{{ $collectionpoints->count() }}</div>
        </a>        
      </li>
       

      @if (Auth::user()->phone != ' ')
      <li class="nav-item">
          <a id="whatsapp" href="{{ Auth::user()->profile->phone}}" target="_blank" class="btn btn-secondary btn-icon btn-sm " aria-label="WhatsApp" >
            <i class="ai-whatsapp text-dark"></i>
        </a>        
      </li>
      @else
      <li class="nav-item">
           
         
      </li> 

      @endif
      

    </ul>

   </div>
</div>


{{-- 
<div class="mt-3">
    <div class="tab-content">
        @forelse ($goods as $good)
        <div role="tabpanel">
            <div class="card border-1 mt-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <a class="d-inline-block flex-shrink-0 bg-secondary rounded-1 p-md-2 p-lg-3" >
                            <img src="{{ Storage::url($good->image) }}" class="border-0 rounded-1" alt="Circle image" width="50" height="50">
                        </a>
                        <div class="ps-3 ps-sm-4">
                            <h4 class="h6 mb-2">
                                <a href="{{ route('goods.edit', $good->id) }}">{{ $good->title }}</a>
                                <i class="ai-circle-check-filled fs-base {{ ( $good->is_visible == '0') ? 'text-warning' : 'text-success' }}   ms-2"></i>
                            </h4>
                            <div class="text-body fs-sm me-3">Disponível em: <span class="text-dark fw-medium"> {{ Auth::user()->profile->address_city }}, {{ Auth::user()->profile->address_district}}, {{ Auth::user()->profile->address_state}} </span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
    
        @endforelse
    </div>
</div>

<div class="mt-3">
    <div class="tab-content">
        @forelse ($invites as $invite)
        <div role="tabpanel">
            <div class="card border-1 mt-3">
                <div class="card-body">
                <div class="d-flex align-items-center">
                        <a class="d-inline-block flex-shrink-0 bg-secondary rounded-circle rounded-1 p-md-2 p-lg-3"  >
                            <img src="{{ asset('assets/img/u3.png') }}" class="border-0 rounded-1" alt="Circle image" width="50" height="50">
                        </a>
                        <div class="ps-3 ps-sm-4">
                            <h4 class="h6 mb-2">
                                <a   >{{ $invite->name }}</a>                               
                            </h4>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
      
        @endforelse
    </div>
</div>

<div class="mt-3">
    <div class="tab-content">
        @forelse ($collectionpoints as $collectionPoint)
        <div role="tabpanel">
            <div class="card border-1 mt-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between w-100" style="max-width: 440px;">

                        <div class="flex-grow-1">
                            <h5 class="card-title">{{ $collectionPoint->title }}</h5>
                        </div>
                    </div>
                    <div class="fs-sm"> Bairro: {{ $collectionPoint->district }}</div>
                    <div class="fs-sm"> {{ $collectionPoint->description }}</div>
                    <div class="fs-sm">

                    </div>
                </div>
            </div>
        </div>
        @empty
       
        @endforelse
    </div>
</div>
--}}



<div class="mt-3">

<nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><b>Dados do sistema </b></li>           
        </ol>
    </nav>
    <div class="tab-content">
         
        <div role="tabpanel">
            <div class="card border-1 mt-3">
                <div class="card-body">
                <div class="row g-3 g-xl-4">
                  <div class="col-md-4 col-sm-6">
                    <div class="h-100 bg-secondary rounded-3 text-center p-4">
                      <h2 class="h6 pb-2 mb-1">Bens</h2>
                      <div class="h2 text-dark mb-2">{{ $goods_all }}</div> 
                      <p class="fs-sm text-body-secondary mb-0">cadastrados</p>                     
                    </div>
                  </div>
                  <div class="col-md-4 col-sm-6">
                    <div class="h-100 bg-secondary rounded-3 text-center p-4">
                      <h2 class="h6 pb-2 mb-1">Contas </h2>
                      <div class="h2 text-dark mb-2">{{ $users_all }}</div>  
                      <p class="fs-sm text-body-secondary mb-0">cadastrados</p>                     
                    </div>
                  </div>
                  <div class="col-md-4 col-sm-12">
                    <div class="h-100 bg-secondary rounded-3 text-center p-4">
                      <h2 class="h6 pb-2 mb-1">Pontos de coleta </h2>
                      <div class="h2 text-dark mb-2">{{ $collectionpoints_all }}</div>    
                      <p class="fs-sm text-body-secondary mb-0">cadastrados</p>                    
                    </div>
                  </div>
              {{--     <div class="col-md-3 col-sm-12">
                    <div class="h-100 bg-secondary rounded-3 text-center p-4">
                      <h2 class="h6 pb-2 mb-1 text-warning">Trockin(s) </h2>
                      <div class="h2 text-primary mb-2">$9,156.74</div>                    
                    </div>
                  </div>
                </div>
--}}
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

          

@endsection

@section('js')
<script>
  function formatPhoneNumber(phone) {
    // Remover todos os caracteres não numéricos do número de telefone
    var cleanedNumber = phone.replace(/\D/g, '');

    // Verificar se o número começa com '9', que é o padrão para números de celular no Brasil
    if (cleanedNumber.charAt(0) === '9') {
      // Adicionar o código de país (55) ao número de celular
      cleanedNumber = '55' + cleanedNumber;
    }

    return cleanedNumber;
  }

  // Função para formatar o número de telefone e atualizar o link do WhatsApp
  function updateWhatsAppLink() {
    var userPhone = "{{ Auth::user()->profile->phone }}";
    var formattedPhone = formatPhoneNumber(userPhone);
    var whatsappLink = "https://wa.me/55" + formattedPhone;
    document.getElementById('whatsapp').href = whatsappLink;

    // Atualizar o número de telefone formatado no texto do link
    document.getElementById('formatted-phone').innerText = formattedPhone;
  }

  // Chamar a função quando o documento estiver pronto
  document.addEventListener('DOMContentLoaded', function() {
    updateWhatsAppLink();
  });
</script>




@endsection