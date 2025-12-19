@extends('_layouts.appadmin')


@section('content')


<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4  ">
	<div class="card-body">

	<!-- List group with icons and badges -->
	<ul class="list-group">
    <li class="list-group-item d-flex align-items-center">
      <i class="ai-box  text-primary fs-xl me-2"></i>
      Bem vindo ao módulo Admin
      <span class="badge bg-secondary ms-auto"> </span>
    </li>
    <li class="list-group-item d-flex align-items-center">
      <i class="ai-user-group mt-n1 text-primary fs-xl me-2"></i>
      Convites enviados
      <span class="badge bg-secondary ms-auto"> </span>
    </li>
    
  </ul>

 
	</div>
</div>

 
@endsection