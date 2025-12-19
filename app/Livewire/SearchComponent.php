<?php

namespace App\Livewire;

use App\Models\CollectionPoint;
use App\Models\Good;
use App\Models\Offer;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class SearchComponent extends Component
{

    use WithPagination;

    protected $paginationTheme = 'bootstrap'; // opcional

    public $category = '';
    public $searchTerm = '';

    public $goods = [];
    public $users = [];
    public $collectionPoints = [];
    public $offers = [];

    public function mount()
    {
        $this->resetResults();
    }

    public function updatedCategory()
    {
        $this->handleSearchUpdate();
    }

    public function updatedSearchTerm()
    {
        $this->handleSearchUpdate();
    }

    /**
     * Método unificado para tratar mudança de categoria ou busca
     */
    private function handleSearchUpdate()
    {
        // Se vazio, limpa tudo
        if (trim($this->searchTerm) === '') {
            $this->resetResults();
            return;
        }

        // Executa consulta
        $this->queryData();
    }

    /**
     * Limpa todos os resultados
     */
    private function resetResults()
    {
        $this->goods = [];
        $this->users = [];
        $this->collectionPoints = [];
        $this->offers = [];
    }

    private function queryData()
    {
        $term = '%' . $this->searchTerm . '%';

        switch ($this->category) {

            case 'goods':
                $this->goods = Good::where(function ($q) use ($term) {
                    $q->where('description', 'like', $term);                        
                })
                    ->get();
                    //->paginate(10);
                break;

            case 'users':
                $this->users = User::with('profile')
                    ->where(function ($q) use ($term) {
                        $q->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term);
                    })
                    ->get();
                break;

            case 'collectionPoints':
                $this->collectionPoints = CollectionPoint::where(function ($q) use ($term) {
                    $q->where('description', 'like', $term)
                        ->orWhere('title', 'like', $term);
                })
                    ->get();
                break;

            case 'offers':
                $term = '%' . $this->searchTerm . '%';

                $this->offers = Offer::with('user')
                    ->where(function ($q) use ($term) {
                        $q->where('title', 'like', $term)
                            ->orWhere('description', 'like', $term);
                    })
                    ->orderBy('validity_date', 'asc')
                    ->paginate(10);
                break;

            default:
                // caso de proteção
                $this->resetResults();
                break;
        }
    }

    public function render()
    {
        return view('livewire.search-component')
            ->extends('_layouts.app')
            ->section('content');
    }
}
