@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Coletores cadastrados por você</li>
    </ol>
</nav>
<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content-center" role="tablist">
            <li class="nav-item">
                <a href="{{ route('collectionPoints.create') }}" class="text-dark btn btn-secondary bg text-dark me-3 me-sm-4" style="text-decoration: none;"> Cadastrar </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('collectionPoints.search') }}" class="text-dark btn btn-secondary bg text-dark me-3 me-sm-4" style="text-decoration: none;"> Pontos de Coleta </a>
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
                                <div class="gallery">
                                    <a href="{{ Storage::url($collector->image) }}" class="gallery-item d-block card-hover">
                                        <div class="d-flex justify-content-center align-items-center position-absolute  top-0 start-0 w-100 h-100 rounded-4 overflow-hidden z-2 opacity-0">
                                            <i class="ai-zoom-in fs-2 text-white position-relative z-2"></i>
                                            <div class="position-absolute bottom-0 start-0 w-100 text-center text-white fs-sm fw-medium z-2 pb-3">
                                            </div>
                                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-40"></div>
                                        </div>
                                        <img src="{{ Storage::url($collector->image) }}" class=" border-0 rounded-1" alt=" {{ $collector->title }}" width="100" height="100">
                                    </a>
                                </div>
                                <div class="ps-3 ps-sm-4">
                                    <h4 class="h6 mb-2"> <a href="{{ route('collectionPoints.edit', $collector->id) }}">{{ $collector->title }}</a>
                                        <i class="ai-circle-check-filled fs-base {{ ( $collector->is_visible == '0') ? 'text-warning' : 'text-success' }}   ms-2"></i>
                                    </h4>
                                </div>
                            </div>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('collectionPoints.destroy', $collector->id) }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('DELETE') }}
                             {{--   <a href="{{ route('collectionPoints.chat.index',$collector->id) }}" class="btn btn-secondary btn-icon btn-sm mb-1"><i class="ai-chat "> </i></a> --}}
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

<script src="../assets/vendor/lightgallery/lightgallery.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/fullscreen/lg-fullscreen.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/zoom/lg-zoom.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/thumbnail/lg-thumbnail.min.js"></script>