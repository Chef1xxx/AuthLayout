@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Управление пользователями</h1>
                    <a href="{{ route('admin.users.create') }}" 
                       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        + Новый пользователь
                    </a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="py-3 px-4 text-left">ID</th>
                                <th class="py-3 px-4 text-left">Имя</th>
                                <th class="py-3 px-4 text-left">Email</th>
                                <th class="py-3 px-4 text-left">Роль</th>
                                <th class="py-3 px-4 text-left">Статус</th>
                                <th class="py-3 px-4 text-left">Дата регистрации</th>
                                <th class="py-3 px-4 text-left">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $user->id }}</td>
                                    <td class="py-3 px-4 font-medium">{{ $user->name }}</td>
                                    <td class="py-3 px-4">{{ $user->email }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-3 py-1 text-xs rounded-full 
                                            {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $user->role == 'admin' ? 'Админ' : 'Пользователь' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-3 py-1 text-xs rounded-full 
                                            {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $user->is_active ? 'Активен' : 'Заблокирован' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">{{ $user->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.users.show', $user) }}" 
                                               class="text-blue-600 hover:text-blue-800" title="Просмотр">
                                                👁️
                                            </a>
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="text-yellow-600 hover:text-yellow-800" title="Редактировать">
                                                ✏️
                                            </a>
                                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" 
                                                  class="inline">
                                                @csrf
                                                <button type="submit" class="text-orange-600 hover:text-orange-800" 
                                                        title="{{ $user->is_active ? 'Заблокировать' : 'Разблокировать' }}">
                                                    {{ $user->is_active ? '🔒' : '🔓' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                                                  class="inline" onsubmit="return confirm('Удалить пользователя?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" title="Удалить">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection