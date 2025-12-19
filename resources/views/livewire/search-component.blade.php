<div>
    <nav aria-label="navigation tabs">
         @if ($searchTerm)
            <p class="text-muted"></p>
        @else
            <p class="text-muted"> </p>
        @endif
        <ol class="breadcrumb">
             <li class="breadcrumb-item">
                
                <div class="col-sm-">
					 
		  <input type="text" name="search" id="search" placeholder="Pesquisar" style="border: 1px solid ;"
                    class="form-control form-control-sm" wire:model.live.debounce.150ms="searchTerm">     
                     <a href="{{ route('search.index') }}"> </a>
				</div>
				<div class="col-sm-">
					 
					<form method="GET" class="d-flex align-items-center p-1 mt-3">
                    <select name="category" id="select-sm" class="form-select form-select-sm" wire:model.live="category" style="border: 1px solid ;">
                       <option value="" selected disabled>Selecione</option> 
                        <option value="goods">Bens</option> 
                        {{-- <option value="offers">Ofertas</option> --}}
                        <option value="collectionPoints">Pontos de Coleta</option>  
                        <option value="users">Usuários</option>
                    </select>
                </form>        
				</div>
                     
            </li>
            
            
        </ol>
        
    </nav>

    <hr class="mb-4" style="border: 1px solid ;">

    @include('search.goods')

    @include('search.offers')

    @include('search.collectionPoints')

    @include('search.offers')

    @include('search.users')

</div>
