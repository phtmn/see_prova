@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('goods.index') }}">Bens </a></li>
        <li class="breadcrumb-item active" aria-current="page">Mensagens em: <b style="margin-left: 10px; font-size:18px;"> {{ $good->title}} </b></li>
    </ol>
</nav>


<section class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-center">
            <div class="">
                <a id="img" class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0" style="width: 50px; height: 50px; background-image: url( {{ $good->user->profile?->avatar ? Storage::url($good->user->profile->avatar) : asset('assets/img/u3.png') }} );">
                    {{-- <a id="img" href="{{ route('members.show', $good->user->id) }}" class="d-flex flex-column justify-content-end position-relative overflow-hidden rounded-circle bg-size-cover bg-position-center flex-shrink-0" style="width: 100px; height: 100px; background-image: url( {{ $good->user->profile?->avatar ? Storage::url($good->user->profile->avatar) : asset('assets/img/u3.png') }} );">--}}

                </a>
                
            </div>
            <div class="m-2">
                <button type="button" class="btn btn-outline-secondary  rounded-circle " >
  <i class="ai-image text-sucess "></i>
</button> 
                
            </div>
            <div class="">
                <button type="button" class="btn btn-outline-secondary  rounded-circle " data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
  +
</button>
                
            </div>
        </div>



        <div class=" justify-content-between align-items-center">
            <div class="mb-1 mb-sm-6">
                <!-- Link with href -->
 



<!-- Collapse -->
<div class="collapse" id="collapseExample">
  <div class="card card-body">
    <p> <b>Cadastrado em: </b> {{ $good->updated_at->format('d/m/Y H:i') }}</p>
                <p> <b>Para: </b> <span class="badge bg-faded-warning text-warning position-absolute" style="margin-left: 10px;"> {{ $good->goal }}</span> </p>
                <p> <b>Disponível em: </b>
                    @if ($good->user->profile?->address_district != 'NENHUM')
                    {{ $good->user->profile?->address_city }}, {{ $good->user->profile?->address_district }}, {{ $good->user->profile?->address_state }}
                    @endif</b>
                </p>
                <p> <b>Descrição: </b><span>{{ $good->description }}</span></p>
  </div>
</div>
             {{--   <p> <b>Cadastrado em: </b> {{ $good->updated_at->format('d/m/Y H:i') }}</p>
                <p> <b>Para: </b> <span class="badge bg-faded-warning text-warning position-absolute" style="margin-left: 10px;"> {{ $good->goal }}</span> </p>
                <p> <b>Disponível em: </b>
                    @if ($good->user->profile?->address_district != 'NENHUM')
                    {{ $good->user->profile?->address_city }}, {{ $good->user->profile?->address_district }}, {{ $good->user->profile?->address_state }}
                    @endif</b>
                </p>
                <p> <b>Descrição: </b><span>{{ $good->description }}</span></p>
                <p> <b><a href="{{ Storage::url($good->image) }}" class="gallery-item d-block card-hover "><i class="ai-image text-sucess "></i></a> </b> </p> --}}
            </div>
        </div>


        <div class="card-body">
            <div class="chat-area border-rounded overflow-auto px-3">
                @forelse($messages as $message)
                <div class="row">
                    <div class="alert d-flex flex-column {{ Auth::user()->id == $message->user_id ? 'alert-white text-end' : 'alert-secondary text-start' }}" role="alert">
                        {{$message->message ?? '---'}}
                        <span class="send_at">
                            <b><a href="{{ route('goods.search', $message->user->id) }} " style="text-decoration: none;"> {{ $message->user->name }} </a> </b>
                            {{ $message->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="message-box-start text-warning" role="alert">
                    Nenhuma mensagem!
                </div>
                @endforelse
            </div>
            @if($view === 'index')
            <form action="{{ route('goods.chat.store', ['view' => 'index']) }}" method="post" class="mt-2">
                @else
                <form action="{{ route('goods.chat.store', ['view' => 'search']) }}" method="post" class="mt-2">
                    @endif
                    @csrf
                    <input type="hidden" name="good_id" value="{{ $good->id }}">
                    <input type="hidden" name="recipient_id" value="{{ $good->user->id }}">
                    <div class="form-group">
                        <label for="message"><b>Digite sua mensagem: </b></label>
                        <input class="form-control" type="text" name="message" id="message">
                    </div>
                    <div class="col-12 d-flex justify-content-end pt-3">
                        @if($view === 'index')
                        <a class="btn btn-secondary" type="button" href="{{ route('goods.index') }}"><i class="ai-undo"></i></a>
                        @else
                        <a class="btn btn-secondary" type="button" href="{{ route('goods.search') }}"><i class="ai-undo"></i></a>
                        @endif
                        <button class="btn btn-primary ms-3" type="submit"><i class="ai-check   ms-n1"></i></button>
                    </div>
                </form>
        </div>
    </div>
    </div>
</section>

<script src="../assets/vendor/lightgallery/lightgallery.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/fullscreen/lg-fullscreen.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/zoom/lg-zoom.min.js"></script>
<script src="../assets/vendor/lightgallery/plugins/thumbnail/lg-thumbnail.min.js"></script>
@endsection

@section('css')
<style>
    .chat-area {
        height: 25vh;
    }

    .send_at {
        font-size: 10px;
    }
</style>
@endsection