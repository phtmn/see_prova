@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{ route('profile.edit') }}">Meu Perfil</a></li>
	</ol>
</nav>
<form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
	@csrf
	@method('patch')

	<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
		<div class="card-body">

			<div class="d-flex align-items-center justify-content-center">
				<div class="">
					@if (Auth::user()->type === 'user')
					<a id="img"
						class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0"
						href="#"
						data-bs-toggle="dropdown"
						aria-expanded="false"
						style="width: 100px; height: 100px; background-image: url({{ Auth::user()->profile?->avatar ? Storage::url(Auth::user()->profile->avatar) : asset('assets/img/u3.png') }}); ">

						<span class="d-block text-light text-center lh-1 pb-1" style="background-color: rgba(0,0,0,.5)">
							<i class="ai-camera"></i>
						</span>
					</a>
					@endif
					@if (Auth::user()->type === 'userpro')
					<a id="img"
						class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0"
						href="#"
						data-bs-toggle="dropdown"
						aria-expanded="false"
						style="width: 100px; height: 100px; background-image: url({{ Auth::user()->profile?->avatar ? Storage::url(Auth::user()->profile->avatar) : asset('assets/img/u3.png') }}); border: 3px solid #0C674E;">

						<span class="d-block text-light text-center lh-1 pb-1" style="background-color: rgba(0,0,0,.5)">
							<i class="ai-camera"></i>
						</span>
					</a>
					@endif


					<div class="dropdown-menu my-1">
						<a class="dropdown-item fw-normal" href="#">
							<input onchange="previewImagem()" type="file" id="image" name="image" value="{{ asset('assets/img/profile-image') }}/{{ $profile->image }}">
						</a>
					</div>
				</div>

			</div>
			<div class="row g-3 g-sm-4 mt-0 mt-lg-2">
				<div class="col-sm-5">
					<label class="form-label" for="fn">Nome</label>
					<input class="form-control" name="name" type="text" value="{{ Auth::user()->name }}" id="name">
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="fn">E-mail</label>
					<input class="form-control" name="email" type="text" value="{{ Auth::user()->email }}" id="email" readonly>
				</div>
				<div class="col-sm-3">
					<label class="form-label" for="email">WhatsApp</label>
					<input class="form-control" type="tel" name="phone" id="whatsapp" value="{{$profile->phone}}" required>
				</div>
				<div class="col-sm-12">
					<label class="form-label" for="titulo">Bio</label>
					<textarea class="form-control" name="bio" id="bio" cols="30" rows="10" style="height: 100px;">{{ $profile->bio }}</textarea>
				</div>
				<div class="col-sm-3">
					<label class="form-label" for="state">CEP</label>
					<input class="form-control" type="number" name="address_zipcode" value="{{$profile->address_zipcode}}" id="zipcode">
				</div>
				<div class="col-sm-7">
					<label class="form-label" for="state">Rua/Av.</label>
					<input class="form-control" type="text" name="address_street" value="{{$profile->address_street}}" id="address">
				</div>
				<div class="col-sm-2">
					<label class="form-label" for="state">Nº</label>
					<input class="form-control" type="address_number" name="address_number" value="{{$profile->address_number}}">
				</div>
				<div class="col-sm-3">
					<label class="form-label" for="fn">Bairro</label>
					<input class="form-control" name="address_district" type="text" value="{{ $profile->address_district }}" id="district">
				</div>
				<div class="col-sm-5">
					<label class="form-label" for="fn">Cidade</label>
					<input class="form-control" name="address_city" type="text" value="{{ $profile->address_city }}" id="city" required>
				</div>
				<div class="col-sm-4">
					<label class="form-label" for="state">Estado</label>
					<select class="form-control select" name="address_state" id="address_state" required>
						<option value="NENHUM" {{ $profile->address_state == '-' ? 'selected' : '' }}>-</option>
						<option value="AC" {{ $profile->address_state == 'AC' ? 'selected' : '' }}>Acre</option>
						<option value="AL" {{ $profile->address_state == 'AL' ? 'selected' : '' }}>Alagoas</option>
						<option value="AP" {{ $profile->address_state == 'AP' ? 'selected' : '' }}>Amapá</option>
						<option value="AM" {{ $profile->address_state == 'AM' ? 'selected' : '' }}>Amazonas</option>
						<option value="BA" {{ $profile->address_state == 'BA' ? 'selected' : '' }}>Bahia</option>
						<option value="CE" {{ $profile->address_state == 'CE' ? 'selected' : '' }}>Ceará</option>
						<option value="DF" {{ $profile->address_state == 'DF' ? 'selected' : '' }}>Distrito Federal</option>
						<option value="ES" {{ $profile->address_state == 'ES' ? 'selected' : '' }}>Espírito Santo</option>
						<option value="GO" {{ $profile->address_state == 'GO' ? 'selected' : '' }}>Goiás</option>
						<option value="MA" {{ $profile->address_state == 'MA' ? 'selected' : '' }}>Maranhão</option>
						<option value="MS" {{ $profile->address_state == 'MS' ? 'selected' : '' }}>Mato Grosso do Sul</option>
						<option value="MT" {{ $profile->address_state == 'MT' ? 'selected' : '' }}>Mato Grosso</option>
						<option value="MG" {{ $profile->address_state == 'MG' ? 'selected' : '' }}>Minas Gerais</option>
						<option value="PA" {{ $profile->address_state == 'PA' ? 'selected' : '' }}>Pará</option>
						<option value="PB" {{ $profile->address_state == 'PB' ? 'selected' : '' }}>Paraíba</option>
						<option value="PR" {{ $profile->address_state == 'PR' ? 'selected' : '' }}>Paraná</option>
						<option value="PE" {{ $profile->address_state == 'PE' ? 'selected' : '' }}>Pernambuco</option>
						<option value="PI" {{ $profile->address_state == 'PI' ? 'selected' : '' }}>Piauí</option>
						<option value="RJ" {{ $profile->address_state == 'RJ' ? 'selected' : '' }}>Rio de Janeiro</option>
						<option value="RN" {{ $profile->address_state == 'RN' ? 'selected' : '' }}>Rio Grande do Norte</option>
						<option value="RS" {{ $profile->address_state == 'RS' ? 'selected' : '' }}>Rio Grande do Sul</option>
						<option value="RO" {{ $profile->address_state == 'RO' ? 'selected' : '' }}>Rondônia</option>
						<option value="RR" {{ $profile->address_state == 'RR' ? 'selected' : '' }}>Roraima</option>
						<option value="SC" {{ $profile->address_state == 'SC' ? 'selected' : '' }}>Santa Catarina</option>
						<option value="SP" {{ $profile->address_state == 'SP' ? 'selected' : '' }}>São Paulo</option>
						<option value="SE" {{ $profile->address_state == 'SE' ? 'selected' : '' }}>Sergipe</option>
						<option value="TO" {{ $profile->address_state == 'TO' ? 'selected' : '' }}>Tocantins</option>
					</select>
				</div>
			</div>
			<div class="col-12 d-flex justify-content-end pt-3">
				<button class="btn btn-primary ms-3" type="submit"><i class="ai-check   ms-n1"></i>

				</button>
			</div>
		</div>
	</div>
	</div>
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