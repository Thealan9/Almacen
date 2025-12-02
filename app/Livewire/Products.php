<?php

namespace App\Livewire;

use App\Livewire\Registro as LivewireRegistro;
use App\Models\Product;
use App\Models\Registro;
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

    //campos para remover
    public $id_prod;
    public $cantidadRemover;

    //control de modales
    public $createModal = false;
    public $showModal = false;
    public $editModal = false;
    public $deleteModal = false;
    public $removeModal = false;
    public $ProdSeleccionado;
    public $ProdEditando;
    public $ProdEliminar;
    public $ProdSacar;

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

     public function openRemoveModal()
    {
        $this->removeModal = true;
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
        $product = Product::create([
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'categoria' => $this->categoria,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad,
        ]);

        Registro::create([
            'producto_id' => $product-> id,
            'tipo' => 'entrada',
            'producto_nombre'=>$product ->nombre,
            'cantidad_movida' => $product->cantidad,
            'total'=> $product->cantidad,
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
        $stockAnterior = $this->ProdEditando->cantidad;
        $stockNuevo = $this->editcantidad;
        $diferencia = $stockNuevo - $stockAnterior;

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

        if ($diferencia != 0) {
                Registro::create([
                    'producto_id' => $this->ProdEditando->id,
                    'tipo' => 'edicion',
                    'producto_nombre' => $this->ProdEditando->nombre,
                    'cantidad_movida' => $diferencia,
                    'total' => $stockNuevo,
                ]);
            } else{
                Registro::create([
                    'producto_id' => $this->ProdEditando->id,
                    'tipo' => 'edicion',
                    'producto_nombre' => $this->ProdEditando->nombre,
                    'cantidad_movida' => '0' ,
                    'total' => $stockNuevo,
                ]);
            }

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
         Registro::create([
                    'producto_id' => $this->ProdEliminar->id,
                    'tipo' => 'eliminado',
                    'producto_nombre' => $this->ProdEliminar->nombre,
                    'cantidad_movida' => '0' ,
                    'total' => $this->ProdEliminar->cantidad,
                ]);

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

  public function removeProds()
{
    $this->validate([
        'id_prod' => 'required|exists:products,id',
        'cantidadRemover' => 'required|numeric|min:1',
    ]);

    $this->ProdSacar = Product::findOrFail($this->id_prod);

    if ($this->ProdSacar->cantidad < $this->cantidadRemover) {
        $this->addError('cantidadRemover', 'No puedes sacar más productos de los que existen en inventario.');
        return;
    }

    $stockAnterior = $this->ProdSacar->cantidad;
    $stockNuevo = $stockAnterior - $this->cantidadRemover;
    $cantidadRemover = $this->cantidadRemover-$this->cantidadRemover-$this->cantidadRemover;


    $this->ProdSacar->update([
        'cantidad' => $stockNuevo,
    ]);

    Registro::create([
        'producto_id'     => $this->ProdSacar->id,
        'tipo'            => 'salida',
        'producto_nombre' => $this->ProdSacar->nombre,
        'cantidad_movida' => $cantidadRemover,
        'total'           => $stockNuevo,
    ]);

    $this->reset(['id_prod', 'cantidadRemover', 'ProdSacar']);
    $this->removeModal = false;
    session()->flash('message', 'Existencias removidas exitosamente');
}

    public function render()
    {
        $prods = Product::paginate(10);
        return view('livewire.products',compact('prods'));

    }

}
