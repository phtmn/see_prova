@extends('_layouts.app')
 
@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Contas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Cadastrar Conta</li>
    </ol>
</nav>
<form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <section class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="col-sm-5">
                    <label class="form-label" for="name">Nome</label>
                    <input class="form-control" type="text" name="name" id="name" required>
                </div>
                <div class="col-sm-4">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control" type="email" name="email" id="email" required>
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="phone">Telefone</label>
                    <input class="form-control" type="tel" name="phone" id="whatsapp" required>
                </div>
                <div class="col-12 d-flex justify-content-end pt-3">
                    <a class="btn btn-secondary" type="button" href="{{ route('members.index') }}"><i class="ai-undo ms-n1"></i></a>
                    <button class="btn btn-primary ms-3" type="submit"><i class="ai-check  ms-n1"></i>
                    </button>
                </div>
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
</script>
@endsection