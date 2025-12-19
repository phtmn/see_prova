@extends('_layouts.appadmin')

@section('content')
<form action="{{ route('offer.update', $offer->id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    {{ method_field('PUT') }}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('offer.index') }}">Ofertas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar Oferta </li>
    </ol>
</nav> 
    <section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-6">
                    <label class="form-label" for="fn">Título</label>
                    <input class="form-control" type="text" name="title" id="title" value="{{$offer->title}}" required>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="pickup">Validade</label>
                    <input type="date" class="form-control" name="validity_date" id="validity_date" value="{{$offer->validity_date}}" required>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="whatsapp">Contato</label>
                    <input class="form-control" type="text" name="whatsapp" id="whatsapp"  placeholder="WhatsApp" value="{{$offer->whatsapp}}" required >
                </div>
                <div class="mb-3">
                    <label for="file-input" class="form-label">Imagem</label>
                    <input class="form-control" type="file" id="file-input" name="image" value="{{ Storage::url($offer->image) }} required >
                </div>
                <div class="col-sm-12">
                    <label class="form-label" for="titulo">Descrição</label>
                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 75px;" required>{{$offer->description}}</textarea>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end pt-3">
                <a class="btn btn-secondary" type="button" href="{{ route('offer.index') }}"><i class="ai-undo ms-n1"></i></a>
                <button class="btn btn-primary ms-3" type="submit"><i class="ai-check  ms-n1"></i> </button>
            </div>
        </div>
    </section>
</form>
@endsection
@section('js')
<script src="{{ asset('js/jquery-3.1.1.min.js') }}"></script>
<script src="{{ asset('js/jquery.mask.min.js') }}"></script>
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