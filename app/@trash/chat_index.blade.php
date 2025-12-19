@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('collectionPoints.index') }}">Pontos de Coleta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Mensagens em: </li>
    </ol>
</nav>
    <section class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4 mb-4">
        <div class="card-body"> 
   
        <div class="card-header d-flex flex-row justify-content-between align-items-center">
            <div class="d-flex flex-row align-items-center">               
                <div class="ms-1 title"> <b> {{ $collectionPoint->title}} </b></div>                              
            </div>
        </div>
        <div class="card-body">
       
                     
          <div class="chat-area border-rounded overflow-auto px-3">
                @forelse($messages as $message)
                <div class="row">
                    <div class="alert d-flex flex-column {{ Auth::user()->id == $message->user_id ? 'alert-white text-end' : 'alert-secondary text-start' }}" role="alert">
                        {{$message->message ?? '---'}}
                        <span class="send_at"> 
                            <b><a href="{{ route('show.index', $message->user->id) }} " style="text-decoration: none;"> {{ $message->user->name }} </a> </b> 
                            {{ $message->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="message-box-start text-warning" role="alert">
                    Nenhuma mensagem!
                </div>
                @endforelse 
         </div>

            <form action="{{ route('collectionPoints_i.store') }}" method="post" class="mt-2">
                @csrf
                <input type="hidden" name="collection_Point_id" value="{{ $collectionPoint->id }}">
                <input type="hidden" name="recipient_id" value="{{ $collectionPoint->user->id }}">
                <div class="form-group">
                    <label for="message"><b>Digite sua mensagem: </b></label>
                    <input class="form-control" type="text" name="message" id="message">
                </div>
                <div class="col-12 d-flex justify-content-end pt-3">
                <a class="btn btn-secondary" type="button" href="{{ route('collectionPoints.index') }}"><i class="ai-undo"></i></a>
                <button class="btn btn-primary ms-3" type="submit"><i class="ai-check   ms-n1"></i></button>
                </div>
            </form>
           {{-- <small class="text text-warning text-sm"><b>Evite o envie dados sensíveis!</b></small> --}}
        </div>
   
</div>
</div>
    </section>
@endsection

@section('css')
<style>
    .chat-area {
        height: 50vh;
    }

    .send_at {
        font-size: 10px;
    }
</style>
@endsection