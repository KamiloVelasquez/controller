<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\matriz_data as Matriz;
use Livewire\WithPagination;

class Render extends Component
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
        $data = Matriz::where('SERVIDOR_BD', 'like','%'.$this->search.'%')
                        ->orWhere('EVENTO', 'like','%'.$this->search.'%')
                        ->orWhere('ID', 'like','%'.$this->search.'%')
                        ->orWhere('APLICACION', 'like','%'.$this->search.'%')
                        ->orWhere('HERRAMIENTA', 'like','%'.$this->search.'%')
                        ->orWhere('COMPONENTE', 'like','%'.$this->search.'%')
                        ->paginate(50);

        return view('livewire.render', array(
            'data' => $data
        ));
    }

    public function showDetails($id)
    {
        $this->selectedItem = Matriz::find($id);
    }

    public function hideDetailsModal()
    {
        $this->selectedItem = null;
    }
}
