@extends('layouts.admin')

@section('title', 'Gestión de Categorías')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Categorías</h2>
                <p class="text-gray-600 text-sm mt-1">Administra las categorías de tus productos</p>
            </div>
            <a href="{{ route('admin.categorias.create') }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-700 transition-colors flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nueva Categoría
            </a>
        </div>

        @if (session('status_success'))
            <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-lg text-sm border border-green-200">
                {{ session('status_success') }}
            </div>
        @elseif (session('status_error'))
            <div class="mb-6 bg-red-50 text-red-700 p-4 rounded-lg text-sm border border-red-200">
                {{ session('status_error') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-brand-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-brand-700 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-brand-700 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($categorias as $categoria)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $categoria->nombre }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.categorias.edit', $categoria) }}" class="text-blue-600 hover:text-blue-900 mr-4">Editar</a>
                                <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
