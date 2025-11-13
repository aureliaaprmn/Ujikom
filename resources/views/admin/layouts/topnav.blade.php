<!-- Top Navigation -->
<header class="z-10 py-4 bg-white shadow-md">
    <div class="container flex items-center justify-between h-full px-6 mx-auto text-blue-600">
        <!-- Mobile menu button -->
        <button 
            class="p-1 mr-5 -ml-1 rounded-md lg:hidden focus:outline-none" 
            @click="sidebarOpen = !sidebarOpen"
            aria-label="Menu"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        
        <!-- Search input -->
        <div class="flex justify-center flex-1 lg:mr-32">
            <div class="relative w-full max-w-xl mr-6 focus-within:text-blue-500">
                <div class="absolute inset-y-0 flex items-center pl-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input 
                    class="w-full pl-8 pr-2 py-2 text-sm text-gray-700 bg-gray-100 border border-transparent rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    type="text" 
                    placeholder="Search for projects..." 
                    aria-label="Search"
                >
            </div>
        </div>
        
        <ul class="flex items-center flex-shrink-0 space-x-6">
            <!-- Notifications -->
            <li class="relative">
                <button class="relative align-middle rounded-md focus:outline-none" 
                    @click="notificationsOpen = !notificationsOpen" 
                    @keydown.escape="notificationsOpen = false"
                    aria-label="Notifications"
                    aria-haspopup="true"
                    :aria-expanded="notificationsOpen"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
                
                <!-- Notifications dropdown -->
                <div 
                    x-show="notificationsOpen" 
                    @click.away="notificationsOpen = false"
                    class="absolute right-0 z-20 w-64 mt-2 overflow-hidden bg-white rounded-md shadow-lg"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    style="display: none;"
                >
                    <div class="py-2">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <span class="w-2 h-2 mr-2 bg-blue-500 rounded-full"></span>
                            <span>New message from John</span>
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <span class="w-2 h-2 mr-2 bg-green-500 rounded-full"></span>
                            <span>New user registered</span>
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <span class="w-2 h-2 mr-2 bg-yellow-500 rounded-full"></span>
                            <span>Server reboot required</span>
                        </a>
                    </div>
                    <div class="px-4 py-2 text-xs font-medium text-center text-gray-500 border-t border-gray-100">
                        <a href="#" class="text-blue-600 hover:underline">View all notifications</a>
                    </div>
                </div>
            </li>
            
            <!-- Profile dropdown -->
            <li class="relative" x-data="{ profileOpen: false }">
                <button 
                    class="align-middle rounded-full focus:shadow-outline-purple focus:outline-none" 
                    @click="profileOpen = !profileOpen" 
                    @keydown.escape="profileOpen = false"
                    aria-label="Account"
                    aria-haspopup="true"
                    :aria-expanded="profileOpen"
                >
                    <div class="flex items-center">
                        <span class="mr-2 text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        <img 
                            class="object-cover w-8 h-8 rounded-full" 
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=3b82f6&color=fff" 
                            alt="{{ Auth::user()->name }}"
                            aria-hidden="true"
                        >
                    </div>
                </button>
                
                <!-- Profile dropdown menu -->
                <div 
                    x-show="profileOpen" 
                    @click.away="profileOpen = false"
                    class="absolute right-0 z-20 w-48 mt-2 overflow-hidden bg-white rounded-md shadow-lg"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    style="display: none;"
                >
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <span>Your Profile</span>
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <span>Settings</span>
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                {{ __('Logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</header>
