<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Products extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    //campos del formulario de creacion
    public $nombre;
    public $descripcion;
    public $categoria;
    public $precio;
    public $cantidad;


    //campos del formulario de edicion
    public $editnombre;
    public $editdescripcion;
    public $editcategoria;
    public $editprecio;
    public $editcantidad;

    //control de modales
    public $createModal = false;
    public $showModal = false;
    public $editModal = false;
    public $deleteModal = false;
    public $ProdSeleccionado;
    public $ProdEditando;
    public $ProdEliminar;

    //reglas de validación
    protected $rules = [
        'nombre' => 'required|string|max:255',
        'descripcion' => 'required|max:255',
        'categoria' => 'required|string|max:100',
        'precio' => 'required|numeric|min:0',
        'cantidad' => 'required|numeric|min:0',
    ];

    //Resetear campos del formulario de creación
    public function resetCreateForm()
    {
        $this->reset(['nombre', 'descripcion', 'categoria', 'precio', 'cantidad']);
        $this->resetErrorBag();
    }

    //Resetear campos del formulario de edicion
    public function resetEditForm()
    {
        $this->reset(['editnombre', 'editdescripcion', 'editcategoria', 'editprecio', 'editcantidad']);
        $this->resetErrorBag();
    }

    //Mostrar modal de creación
    public function openCreateModal()
    {
        $this->resetCreateForm();
        $this->createModal = true;
    }

    //guardar producto
    public function save(){
        $this->validate();
        Product::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'categoria' => $this->categoria,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad,
        ]);
        $this->resetCreateForm();
        $this->createModal = false;
        session()->flash('message', 'Producto registrado exitosamente');
    }

    //mostrar detalles del prod
    public function show($id)
    {
        $this->ProdSeleccionado = Product::findOrFail($id);
        $this->showModal = true;
    }

    //mostrar detalles del prod en el modal de edicion
    public function edit($id)
    {
        $this->ProdEditando = Product::findOrFail($id);
        $this->editnombre = $this->ProdEditando->nombre;
        $this->editdescripcion = $this->ProdEditando->descripcion;
        $this->editcategoria = $this->ProdEditando->categoria;
        $this->editprecio = $this->ProdEditando->precio;
        $this->editcantidad = $this->ProdEditando->cantidad;

        $this->editModal = true;
    }

    //Actualizar prod
    public function update()
    {
        $this->validate([
            'editnombre' => 'required|string|max:255',
            'editdescripcion' => 'required|max:255',
            'editcategoria' => 'required|string|max:100',
            'editprecio' => 'required|numeric|min:0',
            'editcantidad' => 'required|numeric|min:0',
        ]);

        $this->ProdEditando->update([
            'nombre' => $this->editnombre,
            'descripcion' => $this->editdescripcion,
            'categoria' => $this->editcategoria,
            'precio' => $this->editprecio,
            'cantidad' => $this->editcantidad,
        ]);

        $this->resetEditForm();
        $this->editModal = false;
        session()->flash('message', 'Producto actualizado exitosamente');
    }

    //confirmar eliminación de prod
    public function confirmDelete($id)
    {
        $this->ProdEliminar = Product::findOrFail($id);
        $this->deleteModal = true;
    }

    //eliminar prod
    public function delete()
    {
        $prod = Product::findOrFail($this->ProdEliminar->id);
        $prod->delete();

        $this->deleteModal = false;
        $this->ProdEliminar = null;
        session()->flash('message', 'Producto eliminado exitosamente');

        $prods = Product::paginate(10);
        if($prods->isEmpty() && $this->page > 1) {
        $this->previousPage();
        }
    }

    public function render()
    {
        $prods = Product::paginate(10);
        return view('livewire.products',compact('prods'));

    }

}
