<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Korunabd24') }} - Trusted News Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js (if not already handled by app.js) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif-heading { font-family: 'Playfair Display', serif; }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900 flex flex-col min-h-screen">

    <!-- Top Bar -->
    <div class="bg-slate-900 text-gray-300 py-1.5 text-xs hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span>{{ now()->format('l, F j, Y') }}</span>
                <span class="flex items-center space-x-2">
                    <span class="bg-red-600 text-white px-2 py-0.5 rounded font-bold uppercase tracking-wider text-[10px]">Trending</span>
                    <span class="truncate max-w-sm hover:text-white cursor-pointer transition-colors duration-200">Global markets rally as tech stocks surge to new all-time highs...</span>
                </span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-white transition-colors duration-200">English</a>
                <span class="text-gray-600">|</span>
                <a href="#" class="hover:text-white transition-colors duration-200">বাংলা</a>
                <div class="flex items-center space-x-3 ml-4">
                    <!-- Social Icons -->
                    <a href="#" class="hover:text-blue-400 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                    <a href="#" class="hover:text-blue-300 transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation (Sticky) -->
    <header class="bg-white shadow-sm sticky top-0 z-50 transition-all duration-300" x-data="{ mobileMenuOpen: false, searchOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-3xl font-serif-heading font-extrabold text-slate-900 tracking-tight">
                        Korunabd<span class="text-red-600">24</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-red-600 font-semibold border-b-2 border-red-600 pb-1">Home</a>
                    <a href="#" class="text-gray-600 hover:text-red-600 font-medium transition-colors pb-1">Politics</a>
                    <a href="#" class="text-gray-600 hover:text-red-600 font-medium transition-colors pb-1">Business</a>
                    <a href="#" class="text-gray-600 hover:text-red-600 font-medium transition-colors pb-1">Tech</a>
                    <a href="#" class="text-gray-600 hover:text-red-600 font-medium transition-colors pb-1">Sports</a>
                    <a href="#" class="text-gray-600 hover:text-red-600 font-medium transition-colors pb-1">Entertainment</a>
                </nav>

                <!-- Actions -->
                <div class="hidden md:flex items-center space-x-4">
                    <!-- Search Toggle -->
                    <button @click="searchOpen = !searchOpen" class="text-gray-500 hover:text-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2 bg-slate-900 text-white text-sm rounded-full hover:bg-slate-800 font-medium transition-colors shadow-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-red-600 transition-colors">Sign In</a>
                        <a href="{{ route('register') }}" class="px-5 py-2 bg-red-600 text-white text-sm rounded-full hover:bg-red-700 font-medium transition-colors shadow-sm shadow-red-200">Subscribe</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Search Bar Dropdown -->
            <div x-show="searchOpen" x-cloak x-transition class="py-4 border-t border-gray-100">
                <form class="relative max-w-3xl mx-auto">
                    <input type="text" placeholder="Search news, topics, or authors..." class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-full focus:ring-2 focus:ring-red-600 focus:border-red-600 outline-none transition-shadow shadow-sm">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-2 bg-red-600 text-white rounded-full hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden bg-white border-t border-gray-100 absolute w-full left-0 shadow-lg">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="#" class="block px-3 py-2 text-red-600 font-semibold bg-red-50 rounded-md">Home</a>
                <a href="#" class="block px-3 py-2 text-gray-700 font-medium hover:bg-gray-50 rounded-md">Politics</a>
                <a href="#" class="block px-3 py-2 text-gray-700 font-medium hover:bg-gray-50 rounded-md">Business</a>
                <a href="#" class="block px-3 py-2 text-gray-700 font-medium hover:bg-gray-50 rounded-md">Tech</a>
                <a href="#" class="block px-3 py-2 text-gray-700 font-medium hover:bg-gray-50 rounded-md">Sports</a>
                <hr class="my-2 border-gray-100">
                @auth
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-slate-900 font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 font-medium">Sign In</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 text-red-600 font-medium">Subscribe</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow">
        <!-- Hero / Featured Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main Featured -->
                <div class="lg:col-span-8 group cursor-pointer relative rounded-2xl overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="News Image" class="w-full h-[400px] md:h-[500px] object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 md:p-10 w-full">
                        <span class="inline-block px-3 py-1 bg-red-600 text-white text-xs font-bold uppercase tracking-wider rounded mb-4">Breaking</span>
                        <h1 class="text-3xl md:text-5xl font-serif-heading font-bold text-white leading-tight mb-3 group-hover:text-red-400 transition-colors">
                            The Future of Global Economics: A Comprehensive Analysis
                        </h1>
                        <p class="text-gray-300 md:text-lg mb-4 line-clamp-2">
                            Experts warn of incoming shifts in global trade policies that could reshape the financial landscape over the next decade. Here is what you need to know about the upcoming changes.
                        </p>
                        <div class="flex items-center text-gray-400 text-sm font-medium space-x-4">
                            <span class="flex items-center"><img src="https://ui-avatars.com/api/?name=John+Doe&background=random" class="w-6 h-6 rounded-full mr-2"> John Doe</span>
                            <span>•</span>
                            <span>2 hours ago</span>
                        </div>
                    </div>
                </div>

                <!-- Side Featured Grid -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <!-- Article 1 -->
                    <div class="group cursor-pointer relative rounded-xl overflow-hidden shadow-md flex-1">
                        <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Tech News" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 absolute inset-0">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                        <div class="absolute bottom-0 p-5">
                            <span class="text-blue-400 text-xs font-bold uppercase tracking-wider mb-2 block">Technology</span>
                            <h3 class="text-xl font-serif-heading font-bold text-white group-hover:text-blue-300 transition-colors leading-snug">
                                Revolutionary AI Model Released to the Public
                            </h3>
                            <div class="text-gray-400 text-xs mt-2">4 hours ago</div>
                        </div>
                    </div>
                    
                    <!-- Article 2 -->
                    <div class="group cursor-pointer relative rounded-xl overflow-hidden shadow-md flex-1">
                        <img src="https://images.unsplash.com/photo-1579952363873-27f3bade9f55?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sports News" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 absolute inset-0">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent"></div>
                        <div class="absolute bottom-0 p-5">
                            <span class="text-green-400 text-xs font-bold uppercase tracking-wider mb-2 block">Sports</span>
                            <h3 class="text-xl font-serif-heading font-bold text-white group-hover:text-green-300 transition-colors leading-snug">
                                Local Team Secures Championship Victory in Final Minutes
                            </h3>
                            <div class="text-gray-400 text-xs mt-2">6 hours ago</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content & Sidebar -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <!-- Main News Column (Latest & Category Blocks) -->
                <div class="lg:col-span-8">
                    <!-- Section Header -->
                    <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3 mb-6">
                        <h2 class="text-2xl font-serif-heading font-bold text-slate-900">Latest Stories</h2>
                        <a href="#" class="text-sm font-medium text-red-600 hover:text-red-700 flex items-center">
                            View All <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>

                    <!-- News List Grid -->
                    <div class="space-y-8">
                        @foreach([1, 2, 3, 4] as $item)
                        <!-- Single News Item (Horizontal Card) -->
                        <div class="group flex flex-col md:flex-row gap-6 items-start bg-white p-4 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-full md:w-1/3 shrink-0 overflow-hidden rounded-lg aspect-video md:aspect-square relative">
                                <img src="https://picsum.photos/seed/news{{$item}}/400/300" 
                                     alt="Thumbnail" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                     onerror="this.src='https://via.placeholder.com/400x300.png?text=News'">
                                <div class="absolute top-2 left-2 bg-slate-900 text-white text-[10px] font-bold px-2 py-1 rounded uppercase">Politics</div>
                            </div>
                            <div class="w-full md:w-2/3 flex flex-col">
                                <div class="flex items-center text-gray-500 text-xs font-medium space-x-2 mb-2">
                                    <span>Oct 24, 2023</span>
                                    <span>•</span>
                                    <span>5 min read</span>
                                </div>
                                <h3 class="text-xl md:text-2xl font-serif-heading font-bold text-slate-900 mb-2 group-hover:text-red-600 transition-colors leading-snug">
                                    Senate Passes Sweeping Infrastructure Bill After Marathon Session
                                </h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                                    The historic bipartisan agreement marks a significant victory for the administration, promising to inject billions into repairing roads, bridges, and expanding broadband access across rural communities nationwide.
                                </p>
                                <div class="mt-auto flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Smith&background=random" class="w-8 h-8 rounded-full">
                                        <span class="text-sm font-medium text-slate-900">Sarah Smith</span>
                                    </div>
                                    <a href="#" class="text-sm font-semibold text-slate-900 hover:text-red-600 transition-colors">Read More</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-4 space-y-10">
                    
                    <!-- Trending Widget -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-slate-900 px-6 py-4">
                            <h3 class="text-lg font-serif-heading font-bold text-white flex items-center">
                                <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                Most Read Today
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            @foreach([1, 2, 3, 4, 5] as $index => $item)
                            <div class="flex gap-4 group cursor-pointer">
                                <span class="text-4xl font-serif-heading font-bold text-gray-200 group-hover:text-red-100 transition-colors">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm md:text-base group-hover:text-red-600 transition-colors leading-tight mb-1">
                                        Climate Summit Concludes With New Emissions Targets
                                    </h4>
                                    <span class="text-xs text-gray-500">12,450 Views</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Newsletter Widget -->
                    <div class="bg-gradient-to-br from-red-600 to-red-800 rounded-xl shadow-lg p-8 text-center text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mr-8 -mt-8 opacity-10">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                        </div>
                        <h3 class="text-2xl font-serif-heading font-bold mb-2 relative z-10">Never Miss a Story</h3>
                        <p class="text-red-100 text-sm mb-6 relative z-10">Get the day's top news stories delivered straight to your inbox.</p>
                        <form class="relative z-10">
                            <input type="email" placeholder="Your email address" class="w-full px-4 py-3 rounded-lg text-slate-900 mb-3 focus:outline-none focus:ring-2 focus:ring-white">
                            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 rounded-lg transition-colors">Subscribe Now</button>
                        </form>
                        <p class="text-[10px] text-red-200 mt-4 relative z-10">By subscribing, you agree to our Terms of Service and Privacy Policy.</p>
                    </div>

                    <!-- Advertisement Placeholder -->
                    <div class="bg-gray-100 border border-gray-200 rounded-xl h-[300px] flex flex-col items-center justify-center text-gray-400">
                        <span class="text-sm font-bold uppercase tracking-widest mb-2">Advertisement</span>
                        <div class="w-48 h-48 border-2 border-dashed border-gray-300 rounded flex items-center justify-center">
                            <span>300x250 Ad</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 pt-16 pb-8 text-gray-300 border-t-4 border-red-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div>
                    <a href="/" class="text-3xl font-serif-heading font-extrabold text-white tracking-tight mb-4 inline-block">
                        Korunabd<span class="text-red-500">24</span>
                    </a>
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed">
                        Dedicated to delivering accurate, unbiased, and comprehensive news from around the globe. Stay informed, stay ahead.
                    </p>
                    <div class="flex space-x-4">
                        <!-- Socials -->
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                    </div>
                </div>

                <!-- Categories -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 border-b border-slate-700 pb-2">Categories</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-red-500 transition-colors flex items-center"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Politics & Govt</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors flex items-center"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> World News</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors flex items-center"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Business & Finance</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors flex items-center"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Science & Tech</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors flex items-center"><svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg> Health & Lifestyle</a></li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 border-b border-slate-700 pb-2">Quick Links</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-red-500 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Contact Editorial</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Advertise with Us</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-bold text-lg mb-6 border-b border-slate-700 pb-2">Contact Info</h4>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>123 News Avenue, Press District<br>Dhaka, Bangladesh</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:editor@korunabd24.com" class="hover:text-white transition-colors">editor@korunabd24.com</a>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+880 1234 567890</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} {{ config('app.name', 'Korunabd24') }}. All rights reserved.</p>
                <div class="mt-4 md:mt-0">
                    <span class="text-sm text-gray-500">Designed with modern standards.</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
