@extends('_layouts.app')


@section('content')


<div class="card border-1 py-1 p-md-2 p-xl-3 p-xxl-4">
  <div class="card-body">
    <div class="d-flex align-items-center mt-sm-n1 pb-4 mb-0 mb-lg-1 mb-xl-3">
      <h2 class="h4 mb-0">
        <a class="btn btn-secondary bg text-dark me-3 me-sm-4" type="button" href="{{ route('members.create') }}"><i class="ai-plus  ">
          </i> </a>
      </h2>
    </div>
    <div class="table-responsive" >
      <table class="table" id="example">
        <thead>
          <tr>
            <th></th>
            <th class="text-end"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($data as $d)
          <tr>
            <td scope="row">
              <div class="d-sm-flex align-items-center">
                <div class="pt-3 pt-sm-0 ps-sm-3">
                  <h3 class="h5 mb-2">{{ $d->award }} <b class="text-warning fs-6 ">{{ $d->description }} {{ $d->value }} </b>
                  </h3>
                  <div class="text-muted fw-medium d-flex flex-wrap flex-sm-nowrap align-items-center">
                    <div class="d-flex align-items-center me-3 text-xs" id="contentToCopy-{{ $d->id }}"></div>
                    {{-- <button onclick="copyContent('contentToCopy-{{ $d->id }}', 'copyButton-{{ $d->id }}')" class="btn btn-sm btn-outline-primary w-100 w-md-auto mt-2" type="button" id="copyButton-{{ $d->id }}">
                    <i class="ai-copy me-2 ms-n1"></i>Copiar</button> --}}
                  </div>
                </div>
              </div>

            </td>
            <td class="text-end">
              <form action="{{ route('members.destroy', $d->id) }}" method="post">
                {{ csrf_field() }}
                {{ method_field('DELETE') }}
                </a>
                <button type="submit" class="btn btn-secondary btn-icon btn-sm">
                  <i class="ai-trash "> </i>
                </button>
              </form>
            </td>
          </tr>

          @empty
          <p class="text-warning"><b>Nenhum cadastro</b></p>
          @endforelse

        </tbody>
      </table>
    </div>
  </div>
</div>


@endsection
