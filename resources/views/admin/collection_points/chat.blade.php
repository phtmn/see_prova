@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Mensagens em: <b style="margin-left: 10px; font-size:18px;"> {{ $collectionPoint->id}} </b></li>
    </ol>
</nav>




<section class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">


    <div class="card-body">

        <div class="d-flex align-items-center justify-content-center">
            <div class="">
                {{-- <a id="img" href="{{ route('members.show', $collectionPoint->user->id) }}" class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0" style="width: 100px; height: 100px; background-image: url( {{ $collectionPoint->user->profile->avatar ? Storage::url($collectionPoint->user->profile->avatar) : asset('assets/img/u3.png') }} );"> --}}

                </a>
            </div>
        </div>
        <div class="card-header d-flex flex-row justify-content-between align-items-center">
            <div class="mb-3 mb-sm-6">
                {{-- <p> <b>Cadastrado em: </b> {{ $collectionPoint->updated_at->format('d/m/Y H:i') }}</p>
                <p> <b>Para: </b> <span class="badge bg-faded-warning text-warning position-absolute" style="margin-left: 10px;"> {{ $collectionPoint->title }}</span> </p>
                <p> <b>Disponível em: </b> @if ($collectionPoint->user->profile->address_district != 'NENHUM')
                    {{ $collectionPoint->user->profile->address_city }}, {{ $collectionPoint->user->profile->address_district }}, {{ $collectionPoint->user->profile->address_state }}
                    @endif</b>
                </p>
                <p> <b>Descrição: </b><span>{{ $collectionPoint->description }}</span></p>
                <p> <b><a href="{{ Storage::url($collectionPoint->image) }}" class="gallery-item d-block card-hover"><i class="ai-image text-warning"></i></a> </b> </p> --}}
            </div>
        </div>




        @if($view === 'index')
        <form action="{{ route('collectionPoints.chat.store', ['view' => 'index']) }}" method="post" class="mt-2">
            @else
            <form action="{{ route('collectionPoints.chat.store', ['view' => 'search']) }}" method="post" class="mt-2">
                @endif
                @csrf
                <input type="hidden" name="collection_point_id" value="{{ $collectionPoint->id }}">



                <div class="col-12 d-flex justify-content-end pt-3">
                    @if($view === 'index')
                    <a class="btn btn-secondary" type="button" href="{{ route('collectionPoints.index') }}"><i class="ai-undo"></i></a>
                    @else
                    <a class="btn btn-secondary" type="button" href="{{ route('collectionPoints.search') }}"><i class="ai-undo"></i></a>
                    @endif

                </div>
            </form>
    </div>
    </div>
    </div>
</section>
@endsection

@section('css')
<style>
    .chat-area {
        height: 50vh;
    }

    .send_at {
        font-size: 10px;
    }
</style>
@endsection