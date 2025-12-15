<nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="text-xl font-bold text-gray-800 dark:text-white">
                        CloudApp
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

                    {{-- Dashboard (SEMUA ROLE) --}}
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                       {{ request()->routeIs('dashboard') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500' }}">
                        Dashboard
                    </a>

                    {{-- MENU USER --}}
                    @if(auth()->user()->role === 'user')
                        <a href="{{ route('upload') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('upload') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500' }}">
                            Upload
                        </a>

                        <a href="{{ route('storage') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('storage') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500' }}">
                            List Images
                        </a>
                    @endif

                    {{-- MENU ADMIN --}}
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.users.index') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                           {{ request()->routeIs('admin.users.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500' }}">
                            Kelola User
                        </a>
                    @endif

                </div>
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <span class="text-sm text-gray-600 dark:text-gray-300 mr-4">
                    {{ Auth::user()->name }}
                </span>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm text-red-600 hover:text-red-800">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>
