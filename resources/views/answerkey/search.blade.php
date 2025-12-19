@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('goods.index') }}">Bens</a></li>
        <li class="breadcrumb-item active" aria-current="page">Bens ativos no sistema</li>
    </ol>
</nav>


<div class=" border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="row pt-sm-2 pt-lg-0">
        <!-- Page content-->
        <div class="col-lg-12 pt-4 pb-2 pb-sm-4">
            {{-- <div class="d-flex align-items-center mb-4">
                <h1 class="h2 mb-0">Favorites <span class='fs-base fw-normal text-muted'>({{ $goods->count() }} items)</span></h1>
        </div> --}}
        <div class="  py-1 p-md-2 p-xl-3 p-xxl-4">
            <div class="card-body pb-4">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    @forelse($goods as $good)
                    @if ($good->is_visible == '1')
                    <div class="col pb-2 pb-sm-3">
                        <div class="card-hover position-relative rounded-1 p-3 mb-4">
                            <span class="badge bg-faded-warning text-warning position-absolute top-0 start-0 mt-3 ms-3 ">{{ $good->goal }}</span>
                            {{-- <button class="btn btn-icon btn-sm btn-light bg-light border-0 rounded-circle position-absolute top-0 end-0 mt-3 me-3 zindex-5" type="button" data-bs-toggle="modal" data-bs-target="#modalId{{ $good->id }}">
                            <i class="ai-chat"> </i>
                            </button> --}}
                            <div class="swiper swiper-nav-onhover">
                                <a class="swiper-wrapper" href="{{ route('goods.chat.search', $good->id) }}">
                                    <div class="swiper-slide p-2 p-xl-4">
                                        <img class="d-block mx-auto " src="{{ Storage::url($good->image) }}" width="226" alt="{{ $good->title }}">
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- Modal with tabs and forms Transferir -->
                    <div class="modal fade" id="modalId{{ $good->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">{{ $good->title }}</h4>
                                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="col-sm-12 modal-body tab-content">
                                    <div class="mb-3 mb-sm-6">
                                        <p><b>Cadastrado por:</b> <a href="{{ route('members.show', $good->user->id) }}" style="text-decoration: none;">{{ $good->user->name }}</a></p>
                                        <p><b>Para:</b> Descartar, Desfazer, Dar, Doar</p>
                                        <p><b>Disponível em:</b>
                                            @if ($good->user->profile?->address_district != 'NENHUM')
                                            {{ $good->user->profile?->address_district }},
                                            @endif
                                            @if ($good->user->profile?->address_city != 'NENHUM')
                                            {{ $good->user->profile?->address_city }},
                                            @endif
                                            @if ($good->user->profile?->address_state != 'NENHUM')
                                            {{ $good->user->profile?->address_state }}
                                            @endif
                                        </p>
                                        <p><b>Descrição:</b> {{ $good->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <p class="text-warning"><b>Nenhum cadastro</b></p>
                    @endforelse
                </div>
            </div>
            {{$goods->links()}}
        </div>
    </div>
</div>
</div>

@endsection

