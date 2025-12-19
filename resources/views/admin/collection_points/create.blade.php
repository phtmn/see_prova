@extends('_layouts.appadmin')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Entrega Voluntária</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cadastrar Coletor </li>
    </ol>
</nav>
<form action="{{ route('collectionPoints.store') }}" method="POST" enctype="multipart/form-data">

    @csrf
    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-6">
                    <label class="form-label" for="title">Título</label>
                    <input class="form-control" type="text" name="title" id="title" required>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="pickup">Coleta em domicílio</label>
                    <select class="form-select" name="home_pickup" id="pickup">
                        <option value="1">Sim</option>
                        <option value="0">Não</option>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="whatsapp">Contato</label>
                    <input class="form-control" type="text" name="whatsapp" id="whatsapp" placeholder="WhatsApp">
                </div>

                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image"required>
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="description">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 80px;" required></textarea>
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="material">Material Coletado</label>
                    <textarea class="form-control" name="material" id="material" cols="30" rows="10" style="height: 40px;" required></textarea>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="zipcode">CEP</label>
                    <input class="form-control" type="number" name="zipcode" id="zipcode" required>
                </div>
                <div class="col-sm-7">
                    <label class="form-label" for="address">Rua/Av.</label>
                    <input class="form-control" type="text" name="address" id="address">
                </div>
                <div class="col-sm-2">
                    <label class="form-label" for="number">Nº</label>
                    <input class="form-control" type="number" name="number">
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="district">Bairro</label>
                    <input class="form-control" name="district" type="text" id="district">
                </div>
                <div class="col-sm-5">
                    <label class="form-label" for="city">Cidade</label>
                    <input class="form-control" name="city" type="text" id="city">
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
                            <li class="breadcrumb-item text-warning" aria-current="page" ><b>Visibilidade</b></li>
                        </ol>
                    </nav>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_visible" name="is_visible" value="1">
                        <label class="form-check-label" for="is_visible">
                            Publicado
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-12">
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