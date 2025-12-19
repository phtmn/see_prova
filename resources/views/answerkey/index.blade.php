@extends('_layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('answerkey.index') }}">Gabaritos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Gabaritos cadastrados </li>
    </ol>
</nav>
<div class="card border-2 py-1 p-md-2 p-xl-3 p-xxl-4">
    <div class="card-body">
        <ul class="nav nav-tabs justify-content" role="tablist">
            <li class="nav-item">
                <a href="{{ route('answerkey.create') }}" class="text-dark btn btn-secondary bg text-dark  " style="text-decoration: none;"> <i class="ai-plus  ms-n1"></i> </a>
            </li>
        </ul>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    
        </tbody>
        </table>
    </div>
</div>
</div>


 

@endsection

 