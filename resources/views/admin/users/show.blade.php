@extends('layouts.app')

@section('title', 'Просмотр пользователя')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Просмотр пользователя</h1>
            <a href="{{ route('admin.users.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                ← Назад к списку
            </a>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <span class="px-3 py-1 text-sm rounded-full 
                            {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $user->role == 'admin' ? 'Администратор' : 'Пользователь' }}
                        </span>
                        <span class="px-3 py-1 text-sm rounded-full 
                            {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $user->is_active ? 'Активен' : 'Заблокирован' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="px-6 py-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Основная информация</h3>
                            <dl class="mt-2 space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">ID пользователя</dt>
                                    <dd class="mt-1 text-lg">{{ $user->id }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">Имя</dt>
                                    <dd class="mt-1 text-lg">{{ $user->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">Email</dt>
                                    <dd class="mt-1 text-lg">{{ $user->email }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Статус и даты</h3>
                            <dl class="mt-2 space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">Дата регистрации</dt>
                                    <dd class="mt-1">{{ $user->created_at->format('d.m.Y H:i') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">Последнее обновление</dt>
                                    <dd class="mt-1">{{ $user->updated_at->format('d.m.Y H:i') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-700">Email подтвержден</dt>
                                    <dd class="mt-1">
                                        @if($user->email_verified_at)
                                            <span class="text-green-600">Да ({{ $user->email_verified_at->format('d.m.Y') }})</span>
                                        @else
                                            <span class="text-red-600">Нет</span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg">
                        Редактировать
                    </a>
                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">
                            {{ $user->is_active ? 'Заблокировать' : 'Разблокировать' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                          class="inline" onsubmit="return confirm('Удалить пользователя {{ $user->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg">
                            Удалить
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection