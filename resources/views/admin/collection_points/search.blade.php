@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Coletores ativos no sistema</li>
    </ol>
</nav>


<div class=" border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="row pt-sm-2 pt-lg-0">
        <!-- Page content-->
        <div class="col-lg-12 pt-4 pb-2 pb-sm-4">

            <div class="py-1 p-md-2 p-xl-3 p-xxl-4">
                <div class="card-body pb-4">
                    
                    <div class="row row-cols-3 row-cols-sm-3 row-cols-md-4 g-4">
                        
                        @forelse($collectors as $collector)
                        @if ($collector->is_visible == '1')
                        @foreach ($users as $user)
                        @if ($user->id == $collector->user_id)
                        <div class="col pb-2 pb-sm-3">
                            <div class="card-hover position-relative bg-secondary rounded-1 p-3 mb-4">{{--<span class="badge bg-faded-warning text-warning position-absolute top-0 start-0 mt-3 ms-3 ">{{ $collector->title }}</span> --}}
                                <div class="swiper swiper-nav-onhover" data-swiper-options='{"loop": true, "navigation": {"prevEl": ".btn-prev", "nextEl": ".btn-next"}}'>
                                    <a class="swiper-wrapper" >
                                    {{-- <a class="swiper-wrapper" href="{{ route('collectionPoints.chat.search',$collector->id) }}"> --}}
                                        <div class="swiper-slide p-2 p-xl-4">
                                            <img class="d-block mx-auto" src="{{ Storage::url($collector->image) }}" width="226" alt="{{ $collector->title }}">
                                            <button class="btn btn-icon btn-sm btn-light bg-light border-0 rounded-circle position-absolute top-0 end-0 mt-3 me-3 zindex-5" type="button" data-bs-toggle="modal" data-bs-target="#modalId{{ $collector->id }}">
                            <i class="ai-plus"> </i>
                            </button>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <!-- Modal with tabs and forms Transferir -->
                    <div class="modal fade" id="modalId{{ $collector->id }}" tabindex="-1" role="dialog">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title">{{ $collector->title }}</h4>
                                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="col-sm-12 modal-body tab-content">
                                    <div class="mb-3 mb-sm-6">
                                        <p><b>Cadastrado por:</b>  {{ $collector->user->name }}</a></p>
                                        <p><b>Descrição:</b> {{ $collector->description }}</p>
                                        <p><b>Disponível em: </b>  {{ $collector->address }}, {{ $collector->district }}, {{ $collector->number }}, {{ $collector->city }}/{{ $collector->state }} </p>
                                    
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endif
                    @endforeach
                    @endif
                    @empty
                    <p class="text-warning"><b>Nenhum cadastro</b></p>
                    @endforelse
                </div>
            </div>
            {{$collectors->links()}}
        </div>
    </div>
</div>
</div>




 
@endsection

<script src="../assets/vendor/lightgallery/lightgallery.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/fullscreen/lg-fullscreen.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/zoom/lg-zoom.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/thumbnail/lg-thumbnail.min.js"></script>