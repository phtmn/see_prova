@extends('_layouts.app')

@section('content')
<form action="{{ route('goods.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('goods.index') }}">Bens</a></li>
            <li class="breadcrumb-item active" aria-current="page">Cadastrar Bem</li>
        </ol>
    </nav>
    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-3">
                    <div class="mb-3">
                        <label for="file-input" class="form-label"><b>Para</b></label>
                        <select class="form-select" name="goal" id="goal">
                            <option value="-" selected disabled>Selecione</option>
                            <option value="1">Descartar</option>
                            {{-- <option value="2">Descartar</option>
                            <option value="3">Desfazer</option>
                            <option value="4">Devolver [Achados & Perdidos]</option>
                            <option value="5">Doar</option>
                            <option value="0">Encontrar [Achados & Perdidos]</option>
                            <option value="6">Reciclar</option>                        
                            <option value="7">Outro</option> --}}
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="mb-3">
                        <label for="file-input" class="form-label"><b>Disponível em</b></label>
                        <select class="form-select" name="availability">
                            <option value="-" selected disabled>Selecione</option>
                            <option value="1">Endereço - Perfil</option>
                            {{-- <option value="2">Endereço - Achados & Perdidos</option>
                            <option value="3">Endereço - Ponto de Coleta</option>  --}}
                            <option value="4">Outra localidade</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label for="file-input" class="form-label"><b>Imagem</b></label>
                        <input class="form-control" type="file" id="file-input" name="image" required>                         
                    </div>
                </div>

                <div class="col-sm-12">
                    <label class="form-label" for="titulo"><b>Descrição</b></label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 75px;" required placeholder="No máximo 200 caracteres!"></textarea>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end pt-3">
                <a class="btn btn-secondary" type="button" href="{{ route('goods.index') }}"><i class="ai-undo ms-n1"></i></a>
                <button class="btn btn-primary ms-3" type="submit"><i class="ai-check  ms-n1"></i> </button>
            </div>
        </div>
    </section>
</form>
@endsection
