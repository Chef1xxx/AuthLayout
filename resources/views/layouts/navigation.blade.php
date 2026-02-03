<nav class="bg-white shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
                    AuthTemplate
                </a>
                
                @auth
                    <div class="ml-10 flex items-center space-x-4">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" 
                               class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                                Панель управления
                            </a>
                        @endif
                        <a href="{{ route('profile') }}" 
                           class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Профиль
                        </a>
                    </div>
                @endauth
            </div>
            
            <div class="flex items-center">
                @auth
                    <span class="text-gray-700 mr-4">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                            Выйти
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium mr-2">
                        Войти
                    </a>
                    <a href="{{ route('register') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Регистрация
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>