@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('goods.index') }}">Bens</a></li>
        <li class="breadcrumb-item active" aria-current="page">Bens cadastrados </li>
    </ol>
</nav>
<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content" role="tablist">
            <li class="nav-item">
                <a href="{{ route('goods.create') }}" class="text-dark btn btn-secondary bg text-dark  " style="text-decoration: none;"> <i class="ai-plus  ms-n1"></i> </a>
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
                    @forelse($goods as $good)
                    <tr>
                        <td class="border-1 py-1 px-0">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <a class="d-inline-block flex-shrink-0 bg-secondary rounded-1 p-md-2 p-lg-3 offer-image-container">
                                        <img src="{{ Storage::url($good->image) }}" class="offer-image">
                                    </a>
                                    <div class="ps-3 ps-sm-4">
                                        <h4 class="h6 mb-2">
                                            <a href="#"> {{ substr($good->description, 0, 50) }} </a>
                                        </h4>
                                        <div class="text-body-secondary fs-sm me-3"><span class="badge bg-secondary text-warning fs-sm">Descartar</span> </div>
                                    </div>
                                </div>
                            </div>
                        </td>
        </div>
        </td>
        <td class="text-end">
            <button type="button"
                class="btn btn-secondary btn-icon btn-sm mb-1 me-1"
                data-bs-toggle="modal"
                data-bs-target="#discardModal"
                data-good-id="{{ $good->id }}"
                data-good-description="{{ substr($good->description, 0, 40) }}"
                title="Descartar Bem">
                <i class="ai-trash"></i>
            </button>
        </td>
        </tr>
        @empty
        <p class="text-warning"><b>Nenhum cadastro.</b></p>
        @endforelse
        </tbody>
        </table>
    </div>
</div>
</div>


<div class="modal fade" id="discardModal" tabindex="-1" aria-labelledby="discardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="discardModalLabel">Motivo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="modal-discard-form" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="discard_reason" id="discard-reason-input" required>
                <p class="mb-3">Selecione o motivo:</p>
                <div class="modal-body">
                    <p class="mb-3">Deseja descartar o item: <b id="good-description-placeholder"></b>?</p>
                    <div class="list-group">
                        <button type="button" class="list-group-item list-group-item-action" data-reason="Apagar Bem">
                            1. Apagar/Excluir Bem cadastrado.
                        </button>
                        <button type="button" class="list-group-item list-group-item-action" data-reason="Descartado pela Plataforma">
                            2. O bem foi <b>descartado com sucesso</b> com ajuda da plataforma.
                        </button>
                    </div>
            </form>
        </div>
        <div class="modal-footer">
            <a type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="ai-undo "></i></a>
            <button type="submit" class="btn btn-danger ms-3" id="confirm-discard-btn" disabled> <i class="ai-check  ms-n1"></i></button>
        </div>
    </div>
</div>
</div>

@endsection

<style>
    .offer-image-container {
        /* Define o tamanho fixo para o container (ex: 120px x 120px) */
        width: 120px;
        height: 120px;
        overflow: hidden;
        /* Garante que nada transborde */
    }

    .offer-image {
        width: 100%;
        height: 100%;
        /* Crucial: Faz a imagem cobrir o contêiner, cortando as bordas se necessário */
        object-fit: cover;
    }
</style>


@push('scripts')
 

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const discardModal = document.getElementById('discardModal');
        // Adiciona uma verificação simples: se o modal não existir, o script para.
        if (!discardModal) return; 
        
        const confirmBtn = document.getElementById('confirm-discard-btn');
        const reasonInput = document.getElementById('discard-reason-input');
        const modalForm = document.getElementById('modal-discard-form');
        const reasonButtons = discardModal.querySelectorAll('.list-group-item-action');
        
        // 🚨 Adiciona verificação de existência para evitar erro se o placeholder não estiver no HTML
        const goodDescriptionPlaceholder = document.getElementById('good-description-placeholder');

        // 1. Ação ao abrir o Modal
        discardModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // Botão que acionou o modal
            const goodId = button.getAttribute('data-good-id');
            const goodDescription = button.getAttribute('data-good-description');

            // 1.1. Prepara o formulário do modal
            // ✅ CORREÇÃO: Usar a sintaxe correta do Blade para a rota
            // Define o ACTION do formulário do modal para a rota de exclusão do item correto
            const actionUrl = '{{ route('goods.destroy', ['good' => 'ID_PLACEHOLDER']) }}';
            modalForm.action = actionUrl.replace('ID_PLACEHOLDER', goodId);

            // 1.2. Limpa e desabilita o botão de confirmação
            reasonInput.value = '';
            confirmBtn.disabled = true;
            confirmBtn.classList.remove('btn-success'); // Removida a classe se estiver presente

            // 1.3. Atualiza o texto do modal
            // ✅ Adiciona verificação para evitar erro de JS se o elemento não for encontrado
            if (goodDescriptionPlaceholder) {
                goodDescriptionPlaceholder.textContent = goodDescription;
            }

            // 1.4. Remove a seleção visual anterior
            reasonButtons.forEach(btn => btn.classList.remove('active'));
        });

        // 2. Ação ao selecionar um motivo
        reasonButtons.forEach(button => {
            button.addEventListener('click', function() {
                // 2.1. Desativa todas as seleções e ativa a atual
                reasonButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                // 2.2. Captura o motivo e preenche o campo oculto
                const selectedReason = this.getAttribute('data-reason');
                reasonInput.value = selectedReason;

                // 2.3. Habilita o botão de confirmação
                confirmBtn.disabled = false;
                confirmBtn.classList.add('btn-danger'); // Use 'btn-danger' ou mantenha 'btn-success' dependendo da sua preferência visual
            });
        });

        // 3. Ação ao confirmar no Modal
        confirmBtn.addEventListener('click', function() {
            // 3.1. Submete o formulário do modal com o motivo
            modalForm.submit();
        });
    });
</script>
@endpush