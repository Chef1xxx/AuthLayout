@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-6">Мой профиль</h1>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Имя</label>
                    <p class="mt-1 text-lg">{{ auth()->user()->name }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p class="mt-1 text-lg">{{ auth()->user()->email }}</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Роль</label>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm rounded-full 
                            {{ auth()->user()->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ auth()->user()->role == 'admin' ? 'Администратор' : 'Пользователь' }}
                        </span>
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Статус</label>
                    <p class="mt-1">
                        <span class="px-3 py-1 text-sm rounded-full 
                            {{ auth()->user()->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ auth()->user()->is_active ? 'Активен' : 'Заблокирован' }}
                        </span>
                    </p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Дата регистрации</label>
                    <p class="mt-1">{{ auth()->user()->created_at->format('d.m.Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection