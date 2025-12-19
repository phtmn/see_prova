@extends('_layouts.appadmin')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Entrega Voluntária</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar Coletor</li>
    </ol>
</nav>
<form action="{{ route('collectionPoints.update', $collectors->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-6">
                    <label class="form-label" for="title">Título</label>
                    <input class="form-control" type="text" name="title" id="title" value="{{$collectors->title}}" required>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="pickup">Coleta em domicílio</label>
                     <select class="form-select" name="home_pickup" id="pickup">
                        <option value="1" {{ $collectors->home_pickup ? 'selected' : '' }}>Sim</option>
                        <option value="0" {{ !$collectors->home_pickup ? 'selected' : '' }}>Não</option>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="whatsapp">Contato</label>
                    <input class="form-control" type="text" name="whatsapp" id="whatsapp" value="{{$collectors->whatsapp}}" placeholder="WhatsApp" >
                </div>                 
                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image" >                  
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="description">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 80px;" required>{{ old('material', $collectors->description) }}</textarea>
                </div>
                 <div class="col-sm-12">
                    <label class="form-label" for="material">Material Coletado</label>
                    <textarea class="form-control" name="material" id="material" cols="30" rows="10" style="height: 40px;" required>{{ old('material', $collectors->material) }}</textarea>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="zipcode">CEP</label>
                    <input class="form-control" type="number" name="zipcode" id="zipcode" value="{{$collectors->zipcode}}">
                </div>
                <div class="col-sm-7">
                    <label class="form-label" for="address">Rua/Av.</label>
                    <input class="form-control" type="text" name="address" id="address" value="{{$collectors->address}}">
                </div>
                <div class="col-sm-2">
                    <label class="form-label" for="number">Nº</label>
                    <input class="form-control" type="number" name="number" value="{{$collectors->number}}">
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="district">Bairro</label>
                    <input class="form-control" name="district" type="text" id="district" value="{{$collectors->district}}">
                </div>
                <div class="col-sm-5">
                    <label class="form-label" for="city">Cidade</label>
                    <input class="form-control" name="city" type="text" id="city" value="{{$collectors->city}}">
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="state">Estado</label>
                    <select class="form-control select" name="state" id="state" required>
                        <option value="NENHUM">-</option>
                        @foreach([
                            'AC'=>'Acre','AL'=>'Alagoas','AP'=>'Amapá','AM'=>'Amazonas','BA'=>'Bahia',
                            'CE'=>'Ceará','DF'=>'Distrito Federal','ES'=>'Espírito Santo','GO'=>'Goiás','MA'=>'Maranhão',
                            'MS'=>'Mato Grosso do Sul','MT'=>'Mato Grosso','MG'=>'Minas Gerais','PA'=>'Pará','PB'=>'Paraíba',
                            'PR'=>'Paraná','PE'=>'Pernambuco','PI'=>'Piauí','RJ'=>'Rio de Janeiro','RN'=>'Rio Grande do Norte',
                            'RS'=>'Rio Grande do Sul','RO'=>'Rondônia','RR'=>'Roraima','SC'=>'Santa Catarina','SP'=>'São Paulo',
                            'SE'=>'Sergipe','TO'=>'Tocantins'
                        ] as $sigla => $nome)
                            <option value="{{ $sigla }}" {{ $collectors->state == $sigla ? 'selected' : '' }}>{{ $nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item text-warning" aria-current="page" ><b>Visibilidade</b></li>
                        </ol>
                    </nav>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" {{ $collectors->is_visible ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_visible">
                            Publicado
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end pt-3">
                <a class="btn btn-secondary" type="button" href="{{ route('collectionPoints.index') }}"><i class="ai-undo ms-n1"></i></a>
                <button class="btn btn-primary ms-3" type="submit"><i class="ai-check  ms-n1"></i> </button>
            </div>
        </div>
    </section>
</form>
@endsection
@section('js')
<script src="{{ asset('js/jquery-3.1.1.min.js') }}"></script>
<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
<script src="{{ asset('js/viaCep.js') }}"></script>
<script>
	$('#whatsapp').mask('(00) 0 0000-0000');

	function previewImagem() {
		let imagem = document.getElementById('image').files[0];
		let preview = document.getElementById('img');

		let reader = new FileReader();

		reader.onloadend = function() {
			preview.style.backgroundImage = `url(${reader.result})`;
		}

		if (imagem) {
			reader.readAsDataURL(imagem);
		} else {
			preview.src = "";
		}
	}
</script>
@endsection

    
