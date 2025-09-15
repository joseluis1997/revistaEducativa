<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Artículos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('admin.articulos.create') }}" class="btn btn-primary mb-4">Nuevo Artículo</a>
            <table class="table-auto w-full bg-white">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Título</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articulos as $articulo)
                    <tr>
                        <td class="border px-4 py-2">{{ $articulo->titulo }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('admin.articulos.edit', $articulo) }}">Editar</a>
                            <form action="{{ route('admin.articulos.destroy', $articulo) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
