@extends('_layouts.app')
 
@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cadastrar Coletor </li>
    </ol>
</nav>
<form action="{{ route('collectionPoints.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <section class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">           
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-12">
                    <label class="form-label" for="fn">Título</label>
                    <input class="form-control" type="text" name="title" id="title" required>
                </div>
                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image" required>
                </div>               
                <div class="col-sm-12">
                    <label class="form-label" for="titulo">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 150px;" required></textarea>
                </div>
                <div class="col-sm-3">
					<label class="form-label" for="state">CEP</label>
					<input class="form-control" type="number" name="zipcode" id="zipcode">
				</div>
				<div class="col-sm-7">
					<label class="form-label" for="state">Rua/Av.</label>
					<input class="form-control" type="text" name="address" id="address">
				</div>
				<div class="col-sm-2">
					<label class="form-label" for="state">Nº</label>
					<input class="form-control" type="number" name="number">
				</div>
				<div class="col-sm-3">
					<label class="form-label" for="fn">Bairro</label>
					<input class="form-control" name="district" type="text" id="district">
				</div>
				<div class="col-sm-5">
					<label class="form-label" for="fn">Cidade</label>
					<input class="form-control" name="city" type="text"  id="city">
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="state">Estado</label>
					<select class="form-control select" name="state" id="state" required>
                    <option value="NENHUM">-</option>
                    <option value="AC">Acre</option>
                    <option value="AL">Alagoas</option>
                    <option value="AP">Amapá</option>
                    <option value="AM">Amazonas</option>
                    <option value="BA">Bahia</option>
                    <option value="CE">Ceará</option>
                    <option value="DF">Distrito Federal</option>
                    <option value="ES">Espírito Santo</option>
                    <option value="GO">Goiás</option>
                    <option value="MA">Maranhão</option>
                    <option value="MS">Mato Grosso do Sul</option>   
                    <option value="MT">Mato Grosso</option>                      
                    <option value="MG">Minas Gerais</option>
                    <option value="PA">Pará</option>
                    <option value="PB">Paraíba</option>
                    <option value="PR">Paraná</option>
                    <option value="PE">Pernambuco</option>
                    <option value="PI">Piauí</option>
                    <option value="RJ">Rio de Janeiro</option>
                    <option value="RN">Rio Grande do Norte</option>
                    <option value="RS">Rio Grande do Sul</option>
                    <option value="RO">Rondônia</option>
                    <option value="RR">Roraima</option>
                    <option value="SC">Santa Catarina</option>
                    <option value="SP">São Paulo</option>
                    <option value="SE">Sergipe</option>
                    <option value="TO">Tocantins</option>
					</select>
				</div>    
               
                <div class="col-sm-12">
                <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">

                            <li class="breadcrumb-item " aria-current="page">Visibilidade</li>
                        </ol>
                    </nav>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1" >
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
@endsection