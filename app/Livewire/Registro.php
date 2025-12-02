<?php

namespace App\Livewire;

use App\Models\Registro as ModelsRegistro;
use Livewire\Component;
use Livewire\WithPagination;

class Registro extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $registros = ModelsRegistro::paginate(10);
        return view('livewire.registro',compact('registros'));

    }
}
