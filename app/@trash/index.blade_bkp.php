@extends('_layouts.app')

@section('content')
<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <form action="{{ route('search.index') }}" method="GET">
        <div class="card-body">
            <div class="row g-3 g-sm-4 mt-0 mt-lg-2">
                <div class="row">
                    <div class="col-sm-6 col-md-4">
                        <label for="term">Pesquisar por:</label>
                        <input class="form-control" type="search" name="term" id="term" placeholder="Digite o que deseja pesquisar" value="{{ Request::get('term') ?? '' }}">
                    </div>
                    <div class="col-sm-6 col-md-2">
                        <label for="state">Estado</label>
                        <select class="form-control select" name="state" id="state">
                            <option value="">Estado</option>
                            @foreach ($states as $key => $state)
                            <option value="{{ $key }}" {{Request::get('state') == $key ? 'selected' : ''}}>{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-2">
                        <label for="operation">Intenção</label>
                        <select class="form-control select" name="operation" id="operation">
                            <option value="">Todas</option>
                            <option value="TOTHINK">Achar</option>
                            <option value="COLLECT">Coletar</option>
                            <option value="DISCARD">Descartar</option>
                            <option value="GIVEBACK">Devolver</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label for="category">Categoria</label>
                        <select class="form-control select" name="category" id="category">
                            <option value="all">Todas</option>
                            @foreach($categories as $category)
                            <option value="{{$category->id}}" {{Request::get('category') == $category->id ? 'selected' : ''}}>{{$category->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 col-md-1">

                        <div class="row d-flex justify-content-end pt-4">
                            <button class="btn btn-primary  " type="submit">&nbsp;&nbsp;<i class="ai-search me-2 ms-n1"></i> </button>
                        </div>
                    </div>

                </div>



                <div class="card border-0 py-1 p-md-2 p-xl-3 p-xxl-4 mt-2">
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                            <!-- Item-->
                            @forelse($results as $stuff)
                            <!-- Show hidden image on top of the content on hover -->
                            <a href="{{ route('chat.create',$stuff->id) }}" class="card card-hover h-100 border-0 bg-secondary rounded-4 text-decoration-none overflow-hidden  mx-1 my-1   ">
                                <div class="card-body d-flex align-items-end position-absolute top-0 start-0 w-100 h-100 opacity-0 bg-size-cover bg-position-center pb-4" style="background-image: url({{ Storage::url($stuff->image) }});">

                                </div>
                                <div class="card-body pb-3">

                                </div>
                                <div class="card-footer border-0 pt-3 mb-3">
                                    <p class="mb-0 text-dark"> <b>{{ $stuff->title }}</b></p>
                                </div>
                            </a>

                            @empty
                            <p class="text-warning"><b>Nenhum Cadastro</b></p>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection