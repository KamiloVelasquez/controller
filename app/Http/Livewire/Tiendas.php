<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\matriz_tienda as Matriztienda;
use Livewire\WithPagination;

class Tiendas extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedItem;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $tiendata = Matriztienda::where('DEPARTAMENTO', 'like','%'.$this->search.'%')
                        ->orWhere('CIUDAD', 'like','%'.$this->search.'%')
                        ->orWhere('ID', 'like','%'.$this->search.'%')
                        ->orWhere('TIENDA', 'like','%'.$this->search.'%')
                        ->orWhere('SUCURSAL', 'like','%'.$this->search.'%')
                        ->orWhere('DIRECCION', 'like','%'.$this->search.'%')
                        ->orWhere('HORARIO', 'like','%'.$this->search.'%')
                        ->paginate(200);

        return view('livewire.tiendas', array(
            'tiendata' => $tiendata
        ));
    }

    public function showDetails($id)
    {
        $this->selectedItem = Matriztienda::find($id);
    }

    public function hideDetailsModal()
    {
        $this->selectedItem = null;
    }
}
