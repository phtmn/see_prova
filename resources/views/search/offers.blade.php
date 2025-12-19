@if ($category == 'offers')
    @foreach ($offers as $offer)

        <!-- Botão / card principal -->
        <a href="#collapse-{{ $offer->id }}"
            class="list-group-item list-group-item-action mb-2 py-3"
            data-bs-toggle="collapse" role="button" aria-expanded="false"
            aria-controls="collapse-{{ $offer->id }}">

            <div class="d-flex align-items-center">

                <!-- FOTO / Thumbnail -->
                <img src="{{ $offer->image ? Storage::url($offer->image) : '/img/no-image.png' }}"
                    class="rounded shadow-sm me-3"
                    style="width: 60px; height: 60px; object-fit: cover;">

                <!-- Título + descrição curta -->
                <div class="flex-grow-1">
                    <p class="fw-semibold mb-0">{{ Str::limit($offer->title, 40) }}</p>
                    <small class="text-muted">{{ Str::limit($offer->description, 70) }}</small>
                </div>

                <!-- Validade -->
                <span class="badge bg-dark text-warning ms-3">
                    {{ \Carbon\Carbon::parse($offer->validity_date)->format('d/m/Y') }}
                </span>

            </div>

        </a>

        <!-- Conteúdo (collapse) -->
        <div class="collapse" id="collapse-{{ $offer->id }}">
            <div class="card card-body">

                <div class="d-flex align-items-start">

                    <!-- Ícones -->
                    <div class="d-flex flex-column align-items-center me-3">

                        @if ($offer->image)
                            <a href="{{ Storage::url($offer->image) }}"
                                class="btn btn-icon btn-sm btn-outline-secondary rounded-circle mb-2"
                                target="_blank">
                                <i class="ai-image"></i>
                            </a>
                        @endif

                        @if (!empty($offer->whatsapp))
                            <a href="https://wa.me/55{{ preg_replace('/\D/', '', $offer->whatsapp) }}"
                                class="btn btn-icon btn-sm btn-outline-success rounded-circle"
                                target="_blank">
                                <i class="ai-whatsapp"></i>
                            </a>
                        @endif
                    </div>

                    <!-- Descrição completa -->
                    <div class="flex-grow-1">
                        <p class="mb-0 text-break">{{ $offer->description }}</p>
                    </div>
                </div>

            </div>
        </div>

    @endforeach

    <!-- Paginação -->
    <div class="mt-3">
        {{ $offers->links() }}
    </div>

@endif
