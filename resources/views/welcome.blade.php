@extends('layouts.app')

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth Layout</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        nav{
        position: absolute;
    top: 0;
    width: 100vw;
}
.bg-red-100{
    display: none!important;
}
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center flex-col-reverser justify-center">
    <div class="text-center">
        <h1 class="text-4xl font-bold mb-4">Добро пожаловать!</h1>
        <p class="text-gray-600 mb-8">Система аутентификации и управления пользователями</p>
        
        <div class="space-x-4">
            <a href="{{ route('login') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium">
                Войти
            </a>
            <a href="{{ route('register') }}" 
               class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium">
                Зарегистрироваться
            </a>
        </div>
    </div>
</body>
</html>