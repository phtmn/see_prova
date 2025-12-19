@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Carteira Digital</a></li>
    </ol>
</nav>
<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content-center" role="tablist">
            <li class="nav-item">
                <button type="button" class="btn btn-secondary bg text-dark me-3 me-sm-4" data-bs-toggle="modal" data-bs-target="#modalId">
                    Transferir
                </button>

            </li>
            <li class="nav-item">
                <button type="button" class="btn btn-secondary bg text-dark me-3 me-sm-4" data-bs-toggle="modal" data-bs-target="#modalId_Receber">
                    Receber
                </button>
            </li>
        </ul>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">

                <li class="breadcrumb-item"> </li>
                <li class="breadcrumb-item active" aria-current="page"><b>Histórico de transações </b></li>
            </ol>
        </nav>
        <div class="fw-semibold fs-4">Saldo atual: <b class="text-primary">{{ Auth::user()->balance->amount ?? '0' }} </b> <b class="text-warning"> trokin </b></div>
        <div class="table-responsive">

            <table class="table">
                <thead>
                    <th>Tipo</th>
                    <th>Para</th>
                    <th>Operação</th>
                    <th>Total antes</th>
                    <th>Total depois</th>
                    <th>Data</th>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->type($transaction->type) }}</td>
                        <td>{{ strtok($transaction->userSender->name ?? $transaction->user->name, ' ') }} {{ $transaction->userSender->profile->phone ?? $transaction->user->profile->phone }}</td>
                        <td>{{$transaction->description ?? ''}}</td>
                        <td class="text-center">{{ $transaction->total_before }}</td>
                        <td class="text-center">{{ $transaction->total_after }}</td>

                        <td>{{ $transaction->date }}</td>
                    </tr>
                    @empty
                    <p class="text-warning"><b>Nenhuma transação</b></p>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>



<!-- Modal with tabs and forms Transferir -->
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
                        <input type="text" class="form-control" id="input-wpp" placeholder="WhatsApp do destinatário">
                    </div>
                    <div class="mb-3 mb-sm-4">
                        <label for="pass1" class="form-label">Valor</label>
                        {{--<input type="number" class="form-control" id="input-amout" placeholder="Valor da transferência"> --}}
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
                            min="1">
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

<!-- Modal with tabs and forms Receber -->
<div class="modal fade" id="modalId_Receber" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body tab-content">
                <div class="mb-3 mb-sm-4">
                    <label for="email1" class="form-label">Para <b>receber</b> trokin(s):</label>
                    <p> 1. Cadastre o seu número de WhatsApp menu Perfil! </p>
                    <p> 2. Informe o número de WhatsApp para a conta que irá realizar a transferência! </p>
                </div>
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