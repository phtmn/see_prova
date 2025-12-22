@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('answerkey.index') }}">Gabaritos</a></li>
        <li class="breadcrumb-item active">Detalhes do Gabarito {{ $answerkey->code }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-4">
        <div class="card border-2 mb-4">
            <div class="card-body">
                <h5 class="card-title">Informações</h5>
                <ul class="list-unstyled fs-sm">
                    <li class="mb-2"><strong>Disciplina:</strong> {{ $answerkey->subject }}</li>
                    <li class="mb-2"><strong>Questões:</strong> {{ $answerkey->question_count }}</li>
                    <li class="mb-2"><strong>Status IA:</strong> 
                        @if($answerkey->status == 'completed')
                            <span class="badge bg-success">Concluído</span>
                        @elseif($answerkey->status == 'processing')
                            <span class="badge bg-warning">Processando...</span>
                        @elseif($answerkey->status == 'failed')
                            <span class="badge bg-danger">Erro</span>
                        @else
                            <span class="badge bg-secondary">Pendente</span>
                        @endif
                    </li>
                </ul>
                <a href="{{ asset('storage/' . $answerkey->attachment) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                    <i class="ai-file me-2"></i> Ver PDF Original
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-2">
            <div class="card-body">
                <h5 class="card-title mb-4">Gabarito e Feedbacks da IA</h5>

                @if($answerkey->status == 'processing')
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <p class="text-muted">O Gemini está analisando sua prova. Aguarde alguns segundos e atualize a página.</p>
                    </div>
                @elseif($answerkey->status == 'failed')
                    <div class="alert alert-danger">
                        <i class="ai-circle-alert me-2"></i> Erro no processamento: {{ $answerkey->error_message }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">Questão</th>
                                    <th style="width: 100px;">Resposta</th>
                                    <th>Feedback / Explicação da IA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($answerkey->responses as $num => $resp)
                                    <tr>
                                        <td class="fw-bold">#{{ $num }}</td>
                                        <td><span class="badge bg-faded-info text-info">{{ $resp }}</span></td>
                                        <td class="text-muted fs-sm">
                                            {{ $answerkey->feedbacks[$num] ?? 'Sem feedback disponível para esta questão.' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection


@if($answerkey->status == 'processing' || $answerkey->status == 'pending')
    <script>
        setTimeout(function(){
            window.location.reload();
        }, 5000); // Recarrega a cada 5 segundos até concluir
    </script>
@endif