<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-6 py-1">
            <h2 class="text-xl font-semibold text-gray-800 leading-tight">
                Editar user {{ $user->name }} 
            </h2>
            <a href="{{ route('users.index') }}" class="text-gray-500 hover:text-gray-700 transition text-sm">
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm border border-gray-200 rounded-lg p-8 relative">
                <div class="space-y-6" style="margin: 20px">

                    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- TÍTULO --}}
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight">
                            {{ $user->name }}  {{ $user->lastname }}
                        </h2>

                        {{-- Nombre --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Apellido --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Apellido</label>
                            <input type="text" name="lastname" value="{{ old('lastname', $user->lastname) }}" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('lastname') border-red-500 @enderror">
                            @error('lastname')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="text" name="email" value="{{ old('email', $user->email) }}" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- DNI --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">DNI</label>
                            <input type="text" name="dni" value="{{ old('dni', $user->dni) }}" readonly
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('dni') border-red-500 @enderror">
                            @error('dni')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Teléfono --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telefono</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-600 focus:outline-none @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Rol --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rol</label>
                            <select name="role_id" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 @error('role_id') border-red-500 @enderror">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" class="w-full border border-gray-300 rounded-md px-3 py-2 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                                <option value="yes" {{ old('status', $user->status) == 'yes' ? 'selected' : '' }}>Si</option>
                                <option value="no" {{ old('status', $user->status) == 'no' ? 'selected' : '' }}>No</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BOTÓN ACTUALIZAR --}}
                        <div class="pt-4">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md shadow-sm transition-colors">
                                Actualizar
                            </button>
                        </div>

                    </form>
                </div>
            </div>   
        </div>
    </div>
</x-app-layout>