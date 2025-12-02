<div>

    <flux:breadcrumbs>
        <flux:breadcrumbs.item href="{{ route('dashboard') }}">Inicio</flux:breadcrumbs.item>
        <flux:breadcrumbs.item href="{{ route('almacen') }}">Listado de productos</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <br><br>
    <hr>
    <br>

    <div class="flex gap-2">
    <flux:button variant="filled" wire:click="openCreateModal" color="green">Añadir al almacén</flux:button>
    <flux:button variant="filled" wire:click="openRemoveModal" color="green">Retirar productos del almacén</flux:button>
    </div>
    <br><br>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-black border border-b divide-y divide-gray-200" style="width: 100%">
            <thead class="border-b bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <th class="py-3 px-4" style="background-color: #f0f0f0">Nro</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Nombre</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Descripcion</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Categoria</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Precio</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0" style="text-align: center">Cantidad</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0" style="text-align: center">Acciones</th>
            </thead>
            <tbody>
                @foreach ($prods as $producto)
                    <tr style="border: 1px solid f0f0f0;">
                        <td class="py-3 px-4" style="text-align: center">{{ $producto->id }}</td>
                        <td style="text-align: center">{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td style="text-align: center">{{ $producto->categoria }}</td>
                        <td style="text-align: center">{{ $producto->precio }}</td>
                        <td style="text-align: center">{{ $producto->cantidad }}</td>
                        <td class="flex gap-2">
                            {{-- <flux:button variant="primary" color="teal" wire:click="show({{ $producto->id }})">Ver
                            </flux:button> --}}
                            <flux:button variant="primary" color="green" wire:click="edit({{ $producto->id }})">Editar
                            </flux:button>
                            <flux:button variant="primary" color="red" wire:click="confirmDelete({{ $producto->id }})">Borrar
                            </flux:button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $prods->links() }}
        </div>

    </div>

    <flux:modal name="remove-product" class="md:w-96" style="width: 600px" wire:model="removeModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Remover existencias</flux:heading>
                <flux:text class="mt-2">Elige el producto y la cantidad requerida</flux:text>
            </div>


            <form wire:submit.prevent="removeProds" class="space-y-4">
                <div>
                    <flux:label for="id_prod">Producto </flux:label>
                    <flux:select wire:model="id_prod" placeholder="Elige tu producto" required >
                    @foreach ($prods as $producto)
                    <flux:select.option value="{{ $producto->id }}">{{ $producto->id }} - {{ $producto->nombre }}</flux:select.option>
                    @endforeach
                    </flux:select>

                    @error('id_prod')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="cantidadRemover">Cantidad </flux:label>
                    <flux:input type="number" id="cantidadRemover" wire:model="cantidadRemover" required />
                    @error('cantidadRemover')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>



                <br><br>

                <div class="flex justify-end">
                    <flux:modal.close name="crear-product" class="mr-2">
                        <flux:button type="button" variant="filled">Cerrar</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="primary">Confirmar</flux:button>
                </div>
            </form>


        </div>
    </flux:modal>



    {{-- Modal para la vista create prod --}}
    <flux:modal name="create-product" class="md:w-96" style="width: 600px" wire:model="createModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Añadir nuevo producto</flux:heading>
                <flux:text class="mt-2">Llene todos los campos requeridos</flux:text>
            </div>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <flux:label for="nombre">Nombre <b>(*)</b></flux:label>
                    <flux:input type="text" id="nombre" wire:model="nombre" required />
                    @error('nombre')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="descripcion">Descripción <b>(*)</b></flux:label>
                    <flux:input type="text" id="descripcion" wire:model="descripcion" required />
                    @error('descripcion')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="categoria">Categoria <b>(*)</b></flux:label>
                    <flux:input type="text" id="categoria" wire:model="categoria" required />
                    @error('categoria')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="precio">Precio <b>(*)</b></flux:label>
                    <flux:input type="number" id="precio" wire:model="precio" required />
                    @error('precio')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="cantidad">Cantidad <b>(*)</b></flux:label>
                    <flux:input type="number" id="cantidad" wire:model="cantidad" required />
                    @error('cantidad')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>


                <br><br>

                <div class="flex justify-end">
                    <flux:modal.close name="crear-product" class="mr-2">
                        <flux:button type="button" variant="filled">Cerrar</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="primary">Añadir producto</flux:button>
                </div>

            </form>

        </div>
    </flux:modal>



    {{-- Modal para la vista show prod --}}
    <flux:modal name="show-product" class="md:w-96" style="width: 600px" wire:model="showModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Datos del producto</flux:heading>
                <flux:text class="mt-2">Datos registrados</flux:text>
            </div>


                @if ($ProdSeleccionado)
                    <div>
                    <flux:label for="nombre">Nombre </flux:label>
                    <p>{{ $ProdSeleccionado->nombre }}</p>
                </div>

                <div>
                    <flux:label for="descripcion">Descripción</flux:label>
                    <p>{{ $ProdSeleccionado->descripcion }}</p>
                </div>

                <div>
                    <flux:label for="categoria">Categoria</flux:label>
                    <p>{{ $ProdSeleccionado->categoria }}</p>
                </div>

                <div>
                    <flux:label for="precio">Precio</flux:label>
                    <p>{{ $ProdSeleccionado->precio }}</p>
                </div>

                <div>
                    <flux:label for="cantidad">Cantidad </flux:label>
                    <p>{{ $ProdSeleccionado->cantidad }}</p>
                </div>
                @endif


                <br><br>

                <div class="flex justify-end">
                    <flux:modal.close name="show-prod" class="mr-2">
                        <flux:button type="button" variant="filled">Cerrar</flux:button>
                    </flux:modal.close>


                </div>



        </div>
    </flux:modal>


    {{-- Modal para la vista edit prod --}}
    <flux:modal name="edit-prod" class="md:w-96" style="width: 600px" wire:model="editModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Editar datos del producto</flux:heading>
                <flux:text class="mt-2">Llene todos los campos requeridos</flux:text>
            </div>

            <form wire:submit.prevent="update" class="space-y-4">
                <div>
                    <flux:label for="nombre">Nombre <b>(*)</b></flux:label>
                    <flux:input type="text" id="nombre" wire:model="editnombre" required />
                    @error('nombre')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="editdescripcion">Descripción <b>(*)</b></flux:label>
                    <flux:input type="text" id="editdescripcion" wire:model="editdescripcion" required />
                    @error('editdescripcion')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="editcategoria">Categoria <b>(*)</b></flux:label>
                    <flux:input type="text" id="editcategoria" wire:model="editcategoria" required />
                    @error('editcategoria')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="editprecio">Precio <b>(*)</b></flux:label>
                    <flux:input type="number" id="editprecio" wire:model="editprecio" required />
                    @error('editprecio')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <flux:label for="editcantidad">Cantidad <b>(*)</b></flux:label>
                    <flux:input type="number" id="editcantidad" wire:model="editcantidad" required />
                    @error('editcantidad')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                </div>


                <br><br>

                <div class="flex justify-end">
                    <flux:modal.close name="edit-prod" class="mr-2">
                        <flux:button type="button" variant="filled">Cerrar</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="primary">Actualizar Producto</flux:button>
                </div>

            </form>

        </div>
    </flux:modal>

     {{-- Modal para la confirmacion de borrado del prod --}}
    <flux:modal name="delete-prod" class="min-w-[22rem]" wire:model="deleteModal">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">¿Eliminar Producto del almacén?</flux:heading>
                <flux:text class="mt-2">
                    <p>Estas a punto de eliminar este producto</p>
                    <p>Esta acción no se puede deshacer</p>
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                 <flux:modal.close name="delete-prod" class="mr-2">
                        <flux:button type="button" variant="filled">Cerrar</flux:button>
                    </flux:modal.close>
                <flux:button type="submit" wire:click="delete" variant="danger">Eliminar registro</flux:button>
            </div>
        </div>
    </flux:modal>


    @if (session('message'))
        <div x-data x-init="Swal.fire({
            icon: 'success',
            title: '{{ session('message') }}',
            showConfirmButton: false,
            timer: 2000,
        })">
        </div>
    @endif


</div>
