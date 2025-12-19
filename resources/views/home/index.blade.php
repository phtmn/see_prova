@extends('_layouts.app')

@section('content')


<div class="mt-3">
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home.index') }}">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">{{ strtok(Auth::user()->name, ' ') }}</li>
    </ol>
  </nav>

  <div class="tab-content">

    <div role="tabpanel">
      <div class="card border-2 mt-3">
        <div class="card-body">
          <h4 class="card-title"> <span class="ai-activity"> </span> </h4>
          <div class="row g-3 g-xl-4">
            <div class="col-md-6 col-sm-6">
              <div class="h-100 bg-secondary rounded-3 text-center p-4">
                <h2 class="h6 pb-2 mb-1 "><b class="text-warning"> <a href="{{ route('transactions.index') }} " class="text-warning">trokin </a> </b> </h2>
                <div class="h2 text-primary mb-2">{{ Auth::user()->balance->amount ?? '0' }}</div>
              </div>
            </div>
            <div class="col-md-6 col-sm-6">
              <div class="h-100 bg-secondary rounded-3 text-center p-4">
                <h2 class="h6 pb-2 mb-1 "> <a href="{{ route('goods.index') }} " class="text-dark">Bens </a> </h2>
                <div class="h2 mb-2 text-success">{{ $totalGoods }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div role="tabpanel">
      <div class="card border-2 mt-3">
        <div class="card-body">
          <h4 class="card-title"> <span class="ai-bar-chart-1"> </span> </h4>
          <div class="row g-3 g-xl-4">
            @foreach($top3 as $user)
            <div class="col-md-4 col-sm-6">
              <div class="h-100 bg-secondary rounded-3 text-center p-4">
                <a href="{{ route('show.index', $user->id) }}">
                  @if (Auth::user()->type === 'user')
                  <img src="{{ $user->profile?->avatar ? Storage::url($user->profile->avatar) : asset('assets/img/u3.png') }}"
                    alt="{{ $user->name }}" class="rounded-circle shadow mb-2  " style="width: 85px; height: 85px;">
                  @endif

                  @if (Auth::user()->type === 'userpro')
                  <img src="{{ $user->profile?->avatar ? Storage::url($user->profile->avatar) : asset('assets/img/u3.png') }}"
                    alt="{{ $user->name }}" class="rounded-circle shadow mb-2  " style="width: 85px; height: 85px; border: 3px solid #0C674E;">
                  @endif
                </a>

                <h6 class="mb-1 text-dark">{{ strtok($user->name, ' ') }}</h6>
                <div class="fs-5 text-primary">
                  <b>{{ $user->balance->amount ?? '0' }} </b> <b class="text-warning"> trokin </b>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{{--
<div class="  mt-3">
    <div class=" ">


      

      <div class="gallery row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4" data-thumbnails="true">
        @forelse($goods as $good)
        <div class="col">
          <div class="card zoom-effect border-0 rounded-4 overflow-hidden">
            <span class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-10 z-2"></span>
            <div class="zoom-effect-wrapper">
              <!-- 1. Todas imagens com tamanho padrão -->
              <img src="{{ $good->image ? Storage::url($good->image) : asset('assets/img/no-image.png') }}"
class="zoom-effect-img image-container img-fluid"
style="height:250px; width:100%; object-fit:cover;"
alt="{{ $good->description ?? 'Bem' }}">
</div>

<!-- Link abre modal e passa dados -->
<!-- Botão / link que abre o modal -->
<a href="#">
</a>

</div>
</div>
@empty
<p class="text-muted">Nenhum bem cadastrado.</p>
@endforelse
</div>

--}}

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
    var userPhone = "{{ Auth::user()->profile?->phone }}";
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