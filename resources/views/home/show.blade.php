@extends('_layouts.app')

@section('content')

<div class="mt-3">

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="#">{{ strtok($userShow->name, ' ') }}</a>
      </li>
    </ol>
  </nav>

  <div class="card border-2 mt-3">
    <div class="card-body">

      {{-- Perfil do usuário --}}
      <div class="row g-4">
        <div class="col-md-4 text-center">
          @if (Auth::user()->type === 'user')
          <img src="{{ $userShow->profile?->avatar 
                      ? Storage::url($userShow->profile->avatar) 
                      : asset('assets/img/u3.png') }}"
            alt="{{ $userShow->name }}"
            class="rounded-circle img-fluid mb-3"
            style="width: 180px; height: 180px; object-fit: cover;">
          @endif
          @if (Auth::user()->type === 'userpro')
          <img src="{{ $userShow->profile?->avatar 
                      ? Storage::url($userShow->profile->avatar) 
                      : asset('assets/img/u3.png') }}"
            alt="{{ $userShow->name }}"
            class="rounded-circle img-fluid mb-3"
            style="width: 180px; height: 180px; object-fit: cover; border: 3px solid #0C674E;">
          @endif
        </div>

        <div class="col-md-8">
          <p class="text-muted">
            @if(!empty($userShow->profile?->phone))

            <a href="https://wa.me/55{{ preg_replace('/\D/', '', $userShow->profile->phone) }}"
              target="_blank"
              class="btn btn-icon btn-sm btn-lg btn-secondary rounded-circle">
              <i class="ai-whatsapp"></i>
            </a>

            @endif
            {{ $userShow->profile?->address_city }}
          </p>


          <div class="row text-center mt-3">
            <div class="col-md-6">
              <div class="bg-secondary rounded-3 p-3 mb-2">
                <h6 class="text-warning">
                  @if(!empty($userShow->profile?->phone))
                  <a href="#" data-bs-toggle="modal" data-bs-target="#modalId" class="text-warning">
                    trokin
                  </a>
                  @else
                  trokin
                  @endif
                </h6>
                <div class="h3 text-primary ">{{ $totalTrokin }}</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="bg-secondary rounded-3 p-3">
                <h6 class="text-dark">Bens</h6>
                <div class="h3 text-success  mt-2">{{ $totalGoods }}</div>
              </div>
            </div>

          </div>
        </div>
      </div>



    </div>
  </div>


  <div class="  mt-3">
    <div class=" ">


      {{-- Lista de bens --}}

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
        <p class="text-muted">Nenhum cadastrado.</p>
        @endforelse
      </div>





    </div>
  </div>

</div>
</div>


</div>
</div>

</div>

<!-- Modal with tabs and forms Receber -->
<div class="modal fade" id="modalId" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body tab-content">
        <div class="mb-3 mb-sm-4">
          <label for="email1" class="form-label">Para <b>transferir</b> trokin(s):</label>
          <p> 1. Digite seu número de WhatsApp da conta que irá receber a transferência! </p>
          <p> 2. Informe o valor da transferência! </p>
        </div>
      </div>
      <div class="modal-body tab-content">
        <form class="tab-pane fade show active mt-n2" id="signin" autocomplete="off" action="" onsubmit="handleTransfer()">
          <div class="mb-3 mb-sm-4">
            <label for="input-wpp" class="form-label">WhatsApp</label>
            <input type="text"
              class="form-control"
              id="input-wpp"
              placeholder="WhatsApp do destinatário"
              value="{{ preg_replace('/\D/', '', $userShow->profile?->phone ?? '') }}" readonly>
          </div>
          <div class="mb-3 mb-sm-4">
            <label for="pass1" class="form-label">Valor</label>
            {{-- <input type="number" class="form-control" id="input-amout" placeholder="Valor da transferência"> --}}
            
            @if (Auth::user()->type === 'user')
            <input type="number"
              class="form-control"
              id="input-amout"
              placeholder="Valor da transferência"
              min="1"
              max="1"
              value="1"
              readonly>
            @endif
            @if (Auth::user()->type === 'userpro')
            <input type="number"
              class="form-control"
              id="input-amout"
              placeholder="Valor da transferência"
              min="1"           
              >
            @endif
            
          </div>
          <div class="col-12 d-flex justify-content-end pt-3">
            <button class="btn btn-primary ms-3" type="submit"><i class="ai-check   ms-n1"></i>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
<script>
  $('#input-wpp').mask('(00) 0 0000-0000');

  function handleTransfer() {
    event.preventDefault();

    const receiver = document.getElementById('input-wpp');
    const amount = document.getElementById('input-amout');


    if (receiver.value === '') {
      return Swal.fire({
        title: 'Error!',
        text: 'Informe um recebedor',
        icon: 'error',
        confirmButtonText: 'Cool'
      })
    }

    if (amount.value === '') {
      return Swal.fire({
        title: 'Error!',
        text: 'Informe o valor da transferência',
        icon: 'error',
        confirmButtonText: 'Cool'
      })
    }

    if (amount.value <= 0) {
      return Swal.fire({
        title: 'Error!',
        text: 'Informe um valor maior que 0.',
        icon: 'error',
        confirmButtonText: 'Cool'
      })
    }

    const data = {
      receiver: receiver.value,
      amount: amount.value
    };

    const options = {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify(data)
    };

    fetch('/transactions/transfer', options)
      .then(response => {
        if (!response.ok) {
          throw new Error('Erro ao processar a requisição');
        }
        return response.json();
      })
      .then(data => {
        console.log(data)
        Swal.fire({
          title: !data.success ? 'Erro!' : 'Sucesso',
          text: data.message,
          icon: data.success ? 'success' : 'error',
          confirmButtonText: 'OK'
        })

        return data.success ?
          window.location.reload() : null
      })
      .catch(error => {
        return Swal.fire({
          title: 'Error!',
          text: error.message,
          icon: 'error',
          confirmButtonText: 'OK'
        })
      });
  }
</script>


@endsection