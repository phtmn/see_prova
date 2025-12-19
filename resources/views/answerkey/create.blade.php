@extends('_layouts.app')

@section('content')
<form action="{{ route('answerkey.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('answerkey.index') }}">Gabaritos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cadastrar Gabarito</li>
        </ol>
    </nav>

    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="subject" class="form-label"><b>Disciplina</b></label>
                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Ex: Matemática" required>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="mb-3">
                        <label for="question_count" class="form-label"><b>Qtd. Questões</b></label>
                        <input type="number" class="form-control" name="question_count" id="question_count" min="1" max="25" required>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="mb-3">
                        <label for="answer_type" class="form-label"><b>Tipo de Resposta</b></label>
                        <select class="form-select" name="answer_type" id="answer_type" required>
                            <option value="" selected disabled>Selecione</option>
                            <option value="boolean">Certo / Errado</option>
                            <option value="abcd">A, B, C, D</option>
                            <option value="abcde">A, B, C, D, E</option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <hr>
                    <h5 class="mb-3">Preencha o Gabarito Oficial</h5>
                    <div id="answers-container" class="row g-2">
                        <div class="col-12 text-muted">Aguardando definição de questões...</div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="mb-3">
                        <label for="attachment" class="form-label"><b>Anexa Prova (PDF)</b></label>
                        <input class="form-control" type="file" id="attachment" name="attachment" required>
                        <div class="form-text">Envie o arquivo que a IA usará como base de correção.</div>
                    </div>
                </div>

            </div>

            <div class="col-12 d-flex justify-content-end pt-3">
                <a class="btn btn-secondary" href="{{ route('answerkey.index') }}">
                    <i class="ai-undo me-2"></i> Cancelar
                </a>
                <button class="btn btn-primary ms-3" type="submit">
                    <i class="ai-check me-2"></i> Salvar
                </button>
            </div>
        </div>
    </section>
</form>
@endsection


<script>
document.addEventListener('DOMContentLoaded', function() {
    const qCountInput = document.getElementById('question_count');
    const aTypeSelect = document.getElementById('answer_type');
    const container = document.getElementById('answers-container');

    function generateInputs() {
        const count = parseInt(qCountInput.value);
        const type = aTypeSelect.value;

        container.innerHTML = ''; // Limpa o container

        if (!count || !type) {
            container.innerHTML = '<div class="col-12 text-muted">Defina a quantidade e o tipo para preencher as respostas.</div>';
            return;
        }

        for (let i = 1; i <= count; i++) {
            let optionsHtml = '';

            // Define as opções baseado no tipo selecionado
            if (type === 'boolean') {
                optionsHtml = '<option value="C">Certo</option><option value="E">Errado</option>';
            } else if (type === 'abcd') {
                optionsHtml = '<option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option>';
            } else if (type === 'abcde') {
                optionsHtml = '<option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option>';
            }

            const col = document.createElement('div');
            col.className = 'col-md-2 col-sm-3 col-4 mb-2';
            col.innerHTML = `
                <div class="input-group">
                    <span class="input-group-text">${i}</span>
                    <select name="answers[${i}]" class="form-select" required>
                        ${optionsHtml}
                    </select>
                </div>
            `;
            container.appendChild(col);
        }
    }

    qCountInput.addEventListener('input', generateInputs);
    aTypeSelect.addEventListener('change', generateInputs);
});
</script>
