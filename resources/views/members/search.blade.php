@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Contas</a></li>
        <li class="breadcrumb-item active" aria-current="page">Contas ativas no sistema</li>
    </ol>
</nav>

<div class=" border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="row pt-sm-2 pt-lg-0">
        <!-- Page content-->
        <div class="col-lg-12 pt-4 pb-2 pb-sm-4">
            
            <div class="  py-1 p-md-2 p-xl-3 p-xxl-4">
                <div class="card-body pb-4">
                   <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    
                    @forelse($users as $user)
                    @if ($user->type != 'admin')
                        <div class="col pb-2 pb-sm-3">
                        <div class="card-hover position-relative  rounded-1 p-3 mb-4">

                       
                        <div class="d-flex align-items-center">
                                <div class="dropdown" >
                                    {{--<a class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0" href="{{ route('members.show', $user->id) }} " data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $user->name }} "> --}}
                                    <a class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0"   data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $user->name }} ">
                                        <div class="swiper-slide p-2 p-xl-4">
                                            <img  class="border-0 border-0 rounded-circle"  src="{{ $user->profile?->avatar ? Storage::url($user->profile->avatar) : asset("assets/img/u2.png") }}" width="226" alt="{{ $user->name }}">
                                        </div>
                                    </a>
                            </div>
                        </div>
                       
                            </div>
                        </div>
                       
                        @endif
                        @empty
                        <p class="text-warning"><b>Nenhum cadastro</b></p>
                        @endforelse
                    </div>
                </div>
                {{$users->links()}}
            </div>
        </div>
    </div>
</div>


@endsection

