@if ($category == 'collectionPoints')
<ul class="list-group list-group-flush">

    @foreach ($collectionPoints as $collectionPoint)
    <li class="list-group-item py-3">

        <div class="d-flex justify-content-between align-items-start">

            <!-- ESQUERDA -->
            <div class="d-flex">

                @if ($collectionPoint->home_pickup == 0)
                <button class="btn btn-icon btn-sm btn-outline-secondary rounded-circle me-3" style="border: 2px solid #0C674E;"
                    data-bs-toggle="modal" data-bs-target="#mapModal{{ $collectionPoint->id }}">
                    <i class="ai-map-pin"></i>
                </button>
                @endif

                @if ($collectionPoint->home_pickup == 1)
                <button class="btn btn-icon btn-sm btn-outline-secondary rounded-circle me-3"
                    data-bs-toggle="modal" data-bs-target="#mapModal{{ $collectionPoint->id }}">
                    <i class="ai-map-pin"></i>
                </button>
                @endif

                <div>

                    <!-- Título -->
                    <h4 class="h6 mb-1 fw-semibold text-dark">
                        {{ $collectionPoint->title }}
                    </h4>

                    <!-- Descrição curta -->
                    <small class="d-block text-muted mb-1">
                        {{ $collectionPoint->city }} {{ $collectionPoint->state }}
                    </small>

                    <!-- Badge categoria -->
                    <span class="badge bg-secondary text-warning fs-sm">
                        {{ $collectionPoint->material ?? '' }}
                    </span>


                </div>
            </div>
            {{--
                    <!-- DIREITA: Imagem -->
                    @if (!empty($collectionPoint->image))
                        <a href="{{ asset('storage/' . $collectionPoint->image) }}" target="_blank"
            class="btn btn-icon btn-sm btn-outline-secondary rounded-circle">
            <i class="ai-image"></i>
            </a>
            @endif
            --}}

            @if (!empty($collectionPoint->whatsapp))
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $collectionPoint->whatsapp) }}"
                target="_blank"
                class="btn btn-icon btn-sm btn-lg btn-secondary rounded-circle">
                <i class="ai-whatsapp"></i>
            </a>
            @endif
        </div>

    </li>

    <!-- MODAL MAPA -->
    <div class="modal fade" id="mapModal{{ $collectionPoint->id }}" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">{{ $collectionPoint->title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <iframe width="100%" height="400" frameborder="0" style="border:0"
                        src="https://www.google.com/maps?q={{ urlencode($collectionPoint->address) }}&output=embed"
                        allowfullscreen></iframe>
                    <small class="d-block text-muted mb-1 mt-2">
                        {{ Str::limit($collectionPoint->description, 150) }}
                    </small>
                </div>

                <div class="modal-footer">
                    @if ($collectionPoint->home_pickup == 0)
                    <span class="badge fs-sm ms-2 m-2 text-white"
                        style="background-color: #0C674E;">
                        Faz coleta em domicílio
                    </span>
                    @endif

                    <!-- WhatsApp -->
                    @if (!empty($collectionPoint->whatsapp))
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $collectionPoint->whatsapp) }}"
                        target="_blank"
                        class="btn btn-icon btn-sm btn-lg btn-secondary rounded-circle">
                        <i class="ai-whatsapp"></i>
                    </a>
                    @endif

                </div>

            </div>
        </div>
    </div>

    @endforeach
</ul>

{{-- Paginação --}}
{{-- {{ $collectionPoints->links() }} --}}
@endif