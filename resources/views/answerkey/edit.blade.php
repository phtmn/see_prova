@extends('_layouts.app')

@section('content')
<form action="{{ route('goods.update', $good->id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    {{ method_field('PUT') }}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('goods.index') }}">Bens</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar Bem</li>
        </ol>
    </nav>
    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-12">
                    <label class="form-label" for="fn">Título</label>
                    <input class="form-control" type="text" name="title" id="title" required value="{{$good->title}}">
                </div>
                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image" value="{{ Storage::url($good->image) }}">
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="titulo">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 150px;" required>{{$good->description}}</textarea>
                </div>
                <div class="col-sm-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                        <li class="breadcrumb-item active" aria-current="page"><b class="form-label" data-bs-toggle="tooltip" data-bs-placement="right" title="Endereço cadastrado no perfil.">Disponível em:</b>
                        </ol>
                    </nav>
                    <input class="form-check-input" type="checkbox" id="discard" name="discard" value="1" checked Disabled>
                    <label class="form-check-label" for="discard">
                        {{ Auth::user()->profile->address_city }}, {{ Auth::user()->profile->address_district}}, {{ Auth::user()->profile->address_state}}
                    </label>
                </div>
                <div class="col-sm-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item active" aria-current="page"><b>Para: </b></li>
                        </ol>
                    </nav>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Dar" {{ $good->goal == 'dar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_dar" data-bs-toggle="tooltip" data-bs-placement="right" title="Entregar algo a alguém voluntariamente, sem a expectativa de receber algo em troca.">
                            Dar
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Descartar" {{ $good->goal == 'descartar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_descartar" data-bs-toggle="tooltip" data-bs-placement="right" title="Livrar-se de algo que já não tem utilidade ou valor, geralmente jogando fora.">
                            Descartar
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Desfazer" {{ $good->goal == 'desfazer' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_desfazer" data-bs-toggle="tooltip" data-bs-placement="right" title="Livrar-se de algo, seja jogando fora, vendendo ou passando adiante.">
                            Desfazer
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Devolver" {{ $good->goal == 'devolver' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_devolver" data-bs-toggle="tooltip" data-bs-placement="right" title="Devolver um bem encontrado ao seu legítimo dono ou a um serviço de achados e perdidos.">
                            Devolver
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Doar" {{ $good->goal == 'doar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_doar" data-bs-toggle="tooltip" data-bs-placement="right" title="Oferecer algo a uma pessoa ou instituição como um ato de caridade, sem esperar retorno.">
                            Doar
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Encontrar" {{ $good->goal == 'encontrar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_encontrar" data-bs-toggle="tooltip" data-bs-placement="right" title="Localizar algo que estava perdido e que pode ser entregue ao dono através de um serviço de achados e perdidos.">
                            Encontrar
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="goal" value="Reciclar" {{ $good->goal == 'reciclar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="goal_reciclar" data-bs-toggle="tooltip" data-bs-placement="right" title="Reprocessar materiais descartados para reutilização, geralmente em um novo formato ou propósito.">
                            Reciclar
                        </label>
                    </div>
                </div>

                <div class="col-sm-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item " aria-current="page">Visibilidade</li>
                        </ol>
                    </nav>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" @if(old('is_visible', $good->is_visible ?? null) == 1) checked @endif>
                        <label class="form-check-label" for="is_visible">
                            Publicado
                        </label>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center align-itens-center">
                <div class="col-12 d-flex justify-content-end pt-3">
                    <a class="btn btn-secondary" type="button" href="{{ route('goods.index') }}"><i class="ai-undo"></i></a>
                    <button class="btn btn-primary ms-3" type="submit"><i class="ai-check "></i></button>
                </div>
            </div>
        </div>
    </section>
</form>
@endsection