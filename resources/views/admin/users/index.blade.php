@extends('_layouts.appadmin')

@section('content')


<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href=" ">Usuários</a></li>
         
    </ol>
</nav>

<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
  <div class="card-body">
    <div class="d-flex align-items-center mt-sm-n1 pb-4 mb-0 mb-lg-1 mb-xl-3">
      <h2 class="h4 mb-0">
        <a class="btn btn-secondary bg text-dark me-3 me-sm-4" type="button" href="{{ route('members.create') }}"><i class="ai-plus  ">
          </i> </a>
      </h2>
    </div>
    <div class="table-responsive" >
      <table class="table" id="example">
        <thead>
          <tr>
            <th></th>
            <th class="text-end"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($data as $d)
                    <tr>
                        <td>
                            <div class="d-sm-flex align-items-center">
                                <div class="pt-3 pt-sm-0 ps-sm-3">
                                    <h3 class="h5 mb-2">
                                        {{ $d->name }} 
                                        <b class="text-warning fs-6">
                                            {{ $d->email }} | SALDO: {{ $d->balance?->amount ?? 0 }}
                                        </b>
                                    </h3>
                                </div>
                            </div>
                        </td>
                        <td class="text-end">
                            <a class="text-primary fs-6 me-2" href="#" onclick="openModal('{{ $d->id }}', event)">trokin</a>
                            <form action="{{ route('members.destroy', $d->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary btn-icon btn-sm">
                                    <i class="ai-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="text-warning text-center"><b>Nenhum cadastro</b></td>
                    </tr>
                    @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal --}}

<div class="modal fade" id="modalTransfer" tabindex="-1" role="dialog">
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
                      <label for="input-wpp" class="form-label">Tipo de Transferencia</label>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="credit" checked>
                        <label class="form-check-label" for="is_visible_1" data-bs-toggle="tooltip" data-bs-placement="right" title="Creditar Trokin no usuário">
                            Crédito
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="type" value="debit">
                        <label class="form-check-label" for="is_visible_1" data-bs-toggle="tooltip" data-bs-placement="right" title="Debitar Trokin no usuário">
                            Débito
                        </label>
                      </div>
                  </div>
                  <div class="mb-3 mb-sm-4">
                      <label for="pass1" cslass="form-label">Valor</label>
                      <input type="number" class="form-control" id="input-amout" placeholder="Valor da transferência">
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
{{-- END MODAL --}}
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
<script>
    const myModal = new bootstrap.Modal(document.getElementById('modalTransfer'));
    let userId;
    
    function openModal(user)
    {
      console.log(user);
      event.preventDefault();
      userId = user;
      myModal.show();
    }

    function handleTransfer() {
        event.preventDefault();

        const amount = document.getElementById('input-amout');
        const type = document.querySelector('.form-check-input:checked');
  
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
            userId: userId,
            amount: amount.value,
            type:type.value
        };

        const options = {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        };
        
        fetch('/user/transaction', options)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erro ao processar a requisição');
                }
                return response.json();
            })
            .then(data => {
                
                Swal.fire({
                    title: !data.success ? 'Erro!' : 'Sucesso',
                    text: data.message,
                    icon: data.success ? 'success' : 'error',
                    confirmButtonText: 'OK'
                })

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
