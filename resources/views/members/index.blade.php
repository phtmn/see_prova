@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Contas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contas cadastrados por você</li>
    </ol>
</nav>
<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content-center" role="tablist">
            <li class="nav-item">
                <a href="{{ route('members.create') }}" class="text-dark btn btn-secondary bg text-dark me-3 me-sm-4" style="text-decoration: none;"> Cadastrar </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('members.search') }}" class="text-dark btn btn-secondary bg text-dark me-3 me-sm-4" style="text-decoration: none;"> Contas </a>
            </li>
        </ul>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td scope="row">
                            <div class="d-sm-flex align-items-center">
                                <div class="ps-3 ps-sm-4">
                                    <h4 class="h6 mb-2"> {{ $d->name }} <b class="text-warning fs-6 ">{{ $d->email }}</b>
                                    </h4>
                                    <div class="text-muted fw-medium d-flex flex-wrap flex-sm-nowrap align-items-center">
                                        <div class="d-flex align-items-center me-3 text-xs" id="contentToCopy-{{ $d->id }}">{!! $d->inviteLink() !!}</div>
                                       {{-- <button
                                            onclick="copyContent('contentToCopy-{{ $d->id }}', 'copyButton-{{ $d->id }}')"
                                            class="btn btn-sm btn-outline-primary w-auto px-2 py-1 mt-1"
                                            type="button"
                                            id="copyButton-{{ $d->id }}">
                                            <i class="ai-copy me-1"></i> Copiar
                                        </button> --}}
                                    </div>
                                </div>
                            </div>

                        </td>
                        <td class="text-end">
                            <form action="{{ route('members.destroy', $d->id) }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                                </a>
                                <button type="submit" class="btn btn-secondary btn-icon btn-sm">
                                    <i class="ai-trash "> </i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <p class="text-warning"><b>Nenhum cadastro</b></p>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

<script>
    function copyContent(divId, buttonId) {
        // Obtém o conteúdo da div
        const content = document.getElementById(divId).innerText;

        // Cria um elemento textarea temporário para realizar a cópia
        const tempElement = document.createElement('textarea');
        document.body.appendChild(tempElement);
        tempElement.value = content;
        tempElement.select();
        document.execCommand('copy');
        document.body.removeChild(tempElement);

        const copyButton = document.getElementById(buttonId);
        copyButton.innerText = 'Copiando';
        setTimeout(() => {
            copyButton.innerHTML = '<i class="ai-copy me-2 ms-n1"></i>Copiar';
        }, 250); // Muda o texto de volta após 2 segundos
    }
</script>