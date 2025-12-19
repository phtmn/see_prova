@extends('_layouts.appadmin')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Entrega Voluntária</a></li>
        <li class="breadcrumb-item active" aria-current="page">Coletores cadastrados </li>
    </ol>
</nav>
<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content" role="tablist">
            <li class="nav-item">
                <a href="{{ route('collectionPoints.create') }}" class="text-dark btn btn-secondary bg text-dark me-3 me-sm-4" style="text-decoration: none;"> + </a>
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
                    @forelse($collectors as $collector)
                    <tr>
                        <td class="border-1 py-1 px-0">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center">
                                    <a class="d-inline-block flex-shrink-0 bg-secondary rounded-1 p-md-2 p-lg-3 offer-image-container">                                       
                                        <img src="{{ Storage::url($collector->image) }}" class="offer-image" alt="Oferta">
                                    </a>
                                    <div class="ps-3 ps-sm-4">
                                        <h4 class="h6 mb-2">
                                            <a href="{{ route('collectionPoints.edit', $collector->id) }}"><i class="ai-circle-check-filled fs-base {{ ( $collector->is_visible == '0') ? 'text-warning' : 'text-success' }}   ms-2"></i> {{ substr($collector->title, 0, 20) }} </a>
                                        </h4>
                                        <div class="text-body-secondary fs-sm me-3">{{ $collector->zipcode }} <span class="text-dark fw-medium">{{ $collector->district }}, {{ $collector->city }}/{{ $collector->state }}</span></div>
                                    </div>
                                </div>                                 
                            </div>                             
                        </td>
                        <td class="text-end">
                            <form action="{{ route('collectionPoints.destroy', $collector->id) }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                                {{-- <a href="{{ route('collectionPoints.chat.index',$collector->id) }}" class="btn btn-secondary btn-icon btn-sm mb-1"><i class="ai-chat "> </i></a> --}}
                                <button type="submit" class="btn btn-secondary btn-icon btn-sm mb-1">
                                    <i class="ai-trash "> </i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <p class="text-warning"><b>Nenhum cadastro</b></p>
                    @endforelse
                </tbody>
            </table>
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