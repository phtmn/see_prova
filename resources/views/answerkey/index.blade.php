@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('answerkey.index') }}">Gabaritos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Gabaritos cadastrados</li>
    </ol>
</nav>

<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="card-title mb-0">Meus Gabaritos</h4>
            <a href="{{ route('answerkey.create') }}" class="btn btn-primary">
                <i class="ai-plus me-2"></i> Novo Gabarito
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Disciplina</th>
                        <th>Tipo</th>
                        <th class="text-center">Questões</th>
                        <th>Data de Criação</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($answerkeys as $key)
                        <tr>
                            <td><span class="badge bg-faded-info text-info fs-sm">{{ $key->code }}</span></td>
                            <td class="fw-bold">{{ $key->subject }}</td>
                            <td>
                                @if($key->answer_type == 'boolean') Certo/Errado 
                                @elseif($key->answer_type == 'abcd') A-D 
                                @else A-E @endif
                            </td>
                            <td class="text-center">{{ $key->question_count }}</td>
                            <td>{{ $key->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('answerkey.show', $key->id) }}" class="btn btn-sm btn-outline-secondary" title="Ver Detalhes">
                                        <i class="ai-eye"></i>
                                    </a>
                                    <form action="{{ route('answerkey.destroy', $key->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este gabarito?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1" title="Excluir">
                                            <i class="ai-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Nenhum gabarito encontrado. <a href="{{ route('answerkey.create') }}">Clique aqui para criar o primeiro.</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection