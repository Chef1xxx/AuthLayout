@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-6">
                    {{ isset($user) ? 'Редактирование пользователя' : 'Создание нового пользователя' }}
                </h1>
                
                <form method="POST" 
                      action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
                    @csrf
                    @if(isset($user))
                        @method('PUT')
                    @endif
                    
                    <div class="space-y-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Имя *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" 
                                   class="w-full px-4 py-2 border rounded-lg @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" 
                                   class="w-full px-4 py-2 border rounded-lg @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                {{ isset($user) ? 'Новый пароль (оставьте пустым, если не меняете)' : 'Пароль *' }}
                            </label>
                            <input type="password" name="password" 
                                   class="w-full px-4 py-2 border rounded-lg @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" 
                                   class="w-full px-4 py-2 border rounded-lg">
                        </div>
                        

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Роль *</label>
                            <select name="role" class="w-full px-4 py-2 border rounded-lg">
                                <option value="user" {{ old('role', $user->role ?? '') == 'user' ? 'selected' : '' }}>
                                    Пользователь
                                </option>
                                <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>
                                    Администратор
                                </option>
                            </select>
                            @error('role')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        

                        <div class="flex justify-end space-x-4 pt-6">
                            <a href="{{ route('admin.users.index') }}" 
                               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Отмена
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                                {{ isset($user) ? 'Обновить' : 'Создать' }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection