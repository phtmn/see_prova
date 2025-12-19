@if ($category == 'goods')
<div class="px-0">
    <div class="list-group">
        @foreach ($goods as $index => $good)
        <a href="{{ route('show.index', $good->user->id) }}"
            class="list-group-item list-group-item-action d-flex align-items-center py-3 user-item rounded-1 ">
            <img src="{{ Storage::url($good->image) }}" class="offer-image" style="width: 75px; height: 75px; object-fit: cover;">
            <div class="ms-3 flex-grow-1">
                <!-- DESCARTAR (Descrição do bem) -->
                <p class="fw-semibold mb-1 text-dark">
                   {{ substr($good->description, 0, 50) }} 
                </p>
                <!-- NOME DO USUÁRIO -->
                <small class="d-block text-muted">
                    <i class="ai-user me-1"></i>
                    {{ $good->user->name }}
                </small>
                <!-- LOCALIZAÇÃO DO BEM -->
                @if ($good->availability == "Perfil")
                <small class="d-block text-muted">
                    <i class="ai-map-pin me-1"></i>
                    {{ optional($good->user->profile)->address_city }} {{ optional($good->user->profile)->address_state }}
                </small>
                @endif

            </div>
        </a>
        @endforeach
    </div>

    {{-- PAGINAÇÃO --}}
    <div class="mt-3">

    </div>

</div>
@endif