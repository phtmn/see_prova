@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar Coletor </li>
    </ol>
</nav>
<form action="{{ route('collectionPoints.update', $collectors->id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    {{ method_field('PUT') }}
    <section class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-12 ">
                    <label class="form-label" for="fn">Título</label>
                    <input class="form-control" type="text" name="title" id="title" required value="{{$collectors->title}}">
                </div>
                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image" value="{{ Storage::url($collectors->image) }}">
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="titulo">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 150px;" required>{{$collectors->description}}</textarea>
                </div>

                <div class="col-sm-3">
                    <label class="form-label" for="state">CEP</label>
                    <input class="form-control" type="number" name="zipcode" id="zipcode" value="{{$collectors->zipcode}}">
                </div>
                <div class="col-sm-7">
                    <label class="form-label" for="state">Rua/Av.</label>
                    <input class="form-control" type="text" name="address" id="address" value="{{$collectors->address}}">
                </div>
                <div class="col-sm-2">
                    <label class="form-label" for="state">Nº</label>
                    <input class="form-control" type="number" name="number" value="{{$collectors->number}}">
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="fn">Bairro</label>
                    <input class="form-control" name="district" type="text" id="district" value="{{$collectors->district}}">
                </div>
                <div class="col-sm-5">
                    <label class="form-label" for="fn">Cidade</label>
                    <input class="form-control" name="city" type="text" id="city" value="{{$collectors->city}}">
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="state">Estado</label>
                    <select class="form-control select" name="state" id="state" required>
                        <option value="NENHUM" {{ $collectors->state == '-' ? 'selected' : '' }}>-</option>
                        <option value="AC" {{ $collectors->state == 'AC' ? 'selected' : '' }}>Acre</option>
                        <option value="AL" {{ $collectors->state == 'AL' ? 'selected' : '' }}>Alagoas</option>
                        <option value="AP" {{ $collectors->state == 'AP' ? 'selected' : '' }}>Amapá</option>
                        <option value="AM" {{ $collectors->state == 'AM' ? 'selected' : '' }}>Amazonas</option>
                        <option value="BA" {{ $collectors->state == 'BA' ? 'selected' : '' }}>Bahia</option>
                        <option value="CE" {{ $collectors->state == 'CE' ? 'selected' : '' }}>Ceará</option>
                        <option value="DF" {{ $collectors->state == 'DF' ? 'selected' : '' }}>Distrito Federal</option>
                        <option value="ES" {{ $collectors->state == 'ES' ? 'selected' : '' }}>Espírito Santo</option>
                        <option value="GO" {{ $collectors->state == 'GO' ? 'selected' : '' }}>Goiás</option>
                        <option value="MA" {{ $collectors->state == 'MA' ? 'selected' : '' }}>Maranhão</option>
                        <option value="MS" {{ $collectors->state == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option>
                        <option value="MT" {{ $collectors->state == 'MT' ? 'selected' : '' }}>Mato Grosso</option>                        
                        <option value="MG" {{ $collectors->state == 'MG' ? 'selected' : '' }}>Minas Gerais</option>
                        <option value="PA" {{ $collectors->state == 'PA' ? 'selected' : '' }}>Pará</option>
                        <option value="PB" {{ $collectors->state == 'PB' ? 'selected' : '' }}>Paraíba</option>
                        <option value="PR" {{ $collectors->state == 'PR' ? 'selected' : '' }}>Paraná</option>
                        <option value="PE" {{ $collectors->state == 'PE' ? 'selected' : '' }}>Pernambuco</option>
                        <option value="PI" {{ $collectors->state == 'PI' ? 'selected' : '' }}>Piauí</option>
                        <option value="RJ" {{ $collectors->state == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option>
                        <option value="RN" {{ $collectors->state == 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option>
                        <option value="RS" {{ $collectors->state == 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option>
                        <option value="RO" {{ $collectors->state == 'RO' ? 'selected' : '' }}>Rondônia</option>
                        <option value="RR" {{ $collectors->state == 'RR' ? 'selected' : '' }}>Roraima</option>
                        <option value="SC" {{ $collectors->state == 'SC' ? 'selected' : '' }}>Santa Catarina</option>
                        <option value="SP" {{ $collectors->state == 'SP' ? 'selected' : '' }}>São Paulo</option>
                        <option value="SE" {{ $collectors->state == 'SE' ? 'selected' : '' }}>Sergipe</option>
                        <option value="TO" {{ $collectors->state == 'TO' ? 'selected' : '' }}>Tocantins</option>
                    </select>
                </div>

                <div class="col-sm-12">
                <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item " aria-current="page">Visibilidade</li>
                        </ol>
                    </nav>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" @if(old('is_visible', $collectors->is_visible ?? null) == 1) checked @endif>
                        <label class="form-check-label" for="active">
                            Publicado
                        </label>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center align-itens-center">
                <div class="col-12 d-flex justify-content-end pt-3">
                    <a class="btn btn-secondary" type="button" href="{{ route('collectionPoints.index') }}"><i class="ai-undo"></i></a>
                    <button class="btn btn-primary ms-3" type="submit"><i class="ai-check "></i></button>
                </div>
            </div>
        </div>
    </section>
</form>
@endsection
@section('js')
<script src="{{ asset('js/jquery-3.1.1.min.js') }}"></script>
<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
<script src="{{ asset('js/viaCep.js') }}"></script>
@endsection