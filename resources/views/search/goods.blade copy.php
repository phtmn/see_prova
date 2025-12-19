@if ($category == 'goods')
<div class="px-0">
    <div class="list-group">

       @foreach ($goods as $index => $good)

        <a href="{{ route('show.index', $user->id) }}"
            class="list-group-item list-group-item-action d-flex align-items-center py-3 user-item">

            <!-- Foto -->
            <img src="{{ $user->profile?->avatar ? Storage::url($user->profile->avatar) : asset('assets/img/u3.png') }}"
                alt="{{ $user->name }}"
                class="rounded-circle shadow-sm"
                style="width: 60px; height: 60px; object-fit: cover;">

            <!-- Nome e detalhes -->
            <div class="ms-3">
                <p class="fw-semibold mb-0">{{ $good->description }}</p>
                <small class="text-muted"> lero lero</small>
            </div>

        </a>
 
        @endforeach

    </div>
</div>
@endif










@if ($category == 'goods')
<div class="gallery row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4" data-thumbnails="true">
    @foreach ($goods as $index => $good)
    <div class="col">
        <div class="card zoom-effect border-0 rounded-4 overflow-hidden">
            <span class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-10 z-2"></span>
            <div class="zoom-effect-wrapper">
                <!-- 1. Todas imagens com tamanho padrão -->
                <img src="{{ Storage::url($good->image) }}" class="zoom-effect-img image-container img-fluid"
                    style="height:250px; width:100%; object-fit:cover;" alt="{{ $good->title }}">
            </div>

            <!-- Link abre modal e passa dados -->
            <!-- Botão / link que abre o modal -->
            <a href="#"
                class="card-body ... modal-trigger"
                data-bs-toggle="modal"
                data-bs-target="#modalId"
                data-index="{{ $index }}"
                data-title="{{ $good->description }}"
                data-description="{{ $good->description }}"
                data-date="{{ $good->created_at->format('d/m/Y') }}"
                data-user="{{ $good->user->name ?? ' ' }}"
                data-user-id="{{ $good->user->id ?? 1 }}"
                data-whatsapp="{{ $good->user->phone ?? '' }}"
                data-user-image="{{ $good->user->profile?->avatar ? Storage::url($good->user->profile->avatar) : asset('assets/img/u3.png') }}"
                data-location="{{ $good->user->profile->location ?? '' }}"
                data-good-image="{{ Storage::url($good->image) }}">
            </a>


        </div>
        <div class="span">{{ $good->description }}</div>
    </div>
    @endforeach
</div>

{{-- {{ $goods->links() }} --}}
@endif


<!-- Modal -->
<div class="modal fade" id="modalId" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">

                <!-- 2. Imagem do usuário clicável -->
                <a id="modalUserImageLink" href="#">
                    <img id="modalUserImage" src="" alt="Usuário" class="rounded-circle mb-3"
                        style="width:80px; height:80px; object-fit:cover;">
                </a>

                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- 4. Layout lado a lado -->
                <div class="row align-items-center">
                    <div class="col-md-6 text-center">
                        <!-- 3. Imagem do bem com tamanho padrão -->
                        <img id="modalGoodImage" src="" alt="Bem" class="img-fluid mb-3 rounded"
                            style="max-height:400px; object-fit:contain;">
                    </div>

                    <div class="col-md-6 text-start">
                        <!-- Nome do usuário com link -->
                        <p><strong>Cadastrado por:</strong>
                            <a id="modalUserNameLink" href="#"><span id="modalUser"></span></a>
                        </p>
                        <p><strong>Para:</strong> <span class="badge bg-secondary text-warning fs-sm">Descartar</span>
                        </p>
                        <p><strong>Disponível em:</strong> <span id="modalLocation"></span></p>
                        <p><strong>Cadastrado em:</strong> <span id="modalDate"></span></p>
                        <hr>
                        <p class="mt-2"><span id="modalDescription"></span></p>
                    </div>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between">
                <button id="prevItem" type="button"
                    class="btn btn-prev btn-icon btn-sm btn-outline-primary rounded-circle" aria-label="Prev">
                    <i class="ai-arrow-left"></i>
                </button>

                <button id="nextItem" type="button"
                    class="btn btn-next btn-icon btn-sm btn-outline-primary rounded-circle" aria-label="Next">
                    <i class="ai-arrow-right"></i>
                </button>
            </div>

        </div>
    </div>
</div>


<script>
    const modal = document.getElementById('modalId');
    let currentIndex = 0;
    let items = [];

    document.querySelectorAll('.modal-trigger').forEach((el, index) => {
        items[index] = el.dataset;
    });

    function updateModal(index) {
        const item = items[index];
        if (!item) return;

        document.getElementById('modalDescription').textContent = item.description;
        document.getElementById('modalDate').textContent = item.date;
        document.getElementById('modalLocation').textContent = item.location ?? '';
        document.getElementById('modalUser').textContent = item.user;
        document.getElementById('modalUserImage').src = item.userImage;
        document.getElementById('modalGoodImage').src = item.goodImage;

        const userUrl = `/show/${item.userId}`;
        document.getElementById('modalUserImageLink').href = userUrl;
        document.getElementById('modalUserNameLink').href = userUrl;

        currentIndex = index;
    }

    modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const index = parseInt(button.getAttribute('data-index'));
        updateModal(index);
    });

    document.getElementById('prevItem').addEventListener('click', function() {
        let newIndex = currentIndex - 1;
        if (newIndex < 0) newIndex = items.length - 1;
        updateModal(newIndex);
    });

    document.getElementById('nextItem').addEventListener('click', function() {
        let newIndex = currentIndex + 1;
        if (newIndex >= items.length) newIndex = 0;
        updateModal(newIndex);
    });
</script>