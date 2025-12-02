<div>
    <flux:breadcrumbs>
        <flux:breadcrumbs.item href="{{ route('dashboard') }}">Inicio</flux:breadcrumbs.item>
        <flux:breadcrumbs.item href="{{ route('almacen') }}">Listado de productos</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <br><br>
    <hr>
    <br>
    <br><br>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-black border border-b divide-y divide-gray-200" style="width: 100%">
            <thead class="border-b bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <th class="py-3 px-4" style="background-color: #f0f0f0">Nro</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Nombre del producto</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Id producto</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">tipo</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0">Cantidad movida</th>
                <th class="py-3 px-4" style="background-color: #f0f0f0" style="text-align: center">Cantidad total</th>
            </thead>
            <tbody>
                @foreach ($registros as $registro)
                    <tr style="border: 1px solid f0f0f0;">
                        <td class="py-3 px-4" style="text-align: center">{{ $registro->id }}</td>
                        <td style="text-align: center">{{ $registro->producto_nombre }}</td>
                        <td style="text-align: center">{{ $registro->producto_id }}</td>
                        <td style="text-align: center">{{ $registro->tipo }}</td>
                        <td style="text-align: center">{{ $registro->cantidad_movida }}</td>
                        <td style="text-align: center">{{ $registro->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $registros->links() }}
        </div>

    </div>
</div>
