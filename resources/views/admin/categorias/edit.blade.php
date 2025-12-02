@extends('layouts.admin')

@section('title', 'Editar Categoría')

@section('content')
    <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Editar Categoría</h2>

        <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <x-input-label for="nombre" value="Nombre de la Categoría" />
                <x-text-input type="text" name="nombre" id="nombre" class="w-full mt-1" :value="old('nombre', $categoria->nombre)" required />
                <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.categorias.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">Cancelar</a>
                <x-primary-button>Actualizar</x-primary-button>
            </div>
        </form>
    </div>
@endsection
