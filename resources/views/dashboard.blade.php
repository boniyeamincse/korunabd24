<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                Dashboard Overview
            </h2>
            <div class="flex space-x-3">
                <button class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors shadow-sm flex items-center">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Last 30 Days
                </button>
                <button class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-700 transition-colors shadow-sm flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add News
                </button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Statistics Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total News -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Total News</p>
                        <h3 class="text-3xl font-extrabold text-slate-900">12,500</h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm z-10">
                    <span class="text-green-500 font-medium flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> 12%</span>
                    <span class="text-gray-400 ml-2">from last month</span>
                </div>
            </div>

            <!-- Published -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-green-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Published</p>
                        <h3 class="text-3xl font-extrabold text-slate-900">10,400</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm z-10">
                    <span class="text-green-500 font-medium flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> 8%</span>
                    <span class="text-gray-400 ml-2">from last month</span>
                </div>
            </div>

            <!-- Drafts -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-slate-100 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Drafts</p>
                        <h3 class="text-3xl font-extrabold text-slate-900">1,200</h3>
                    </div>
                    <div class="w-12 h-12 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm z-10">
                    <span class="text-gray-500 font-medium">— No change</span>
                </div>
            </div>

            <!-- Pending -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-orange-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Pending Approval</p>
                        <h3 class="text-3xl font-extrabold text-slate-900">900</h3>
                    </div>
                    <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm z-10">
                    <span class="text-red-500 font-medium flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg> 4%</span>
                    <span class="text-gray-400 ml-2">requires attention</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Analytics Chart Placeholder --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-2 flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-slate-900">Visitors Analytics</h3>
                    <select class="bg-gray-50 border border-gray-200 text-gray-700 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 p-2">
                        <option>This Week</option>
                        <option>This Month</option>
                        <option>This Year</option>
                    </select>
                </div>
                <!-- Pure CSS Chart Placeholder for visual representation -->
                <div class="flex-1 flex items-end space-x-2 sm:space-x-4 h-64 border-b border-l border-gray-200 p-4">
                    @php
                        $bars = [40, 60, 45, 80, 55, 90, 75];
                        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                    @endphp
                    @foreach($bars as $index => $height)
                    <div class="flex-1 flex flex-col items-center justify-end h-full group relative">
                        <!-- Tooltip -->
                        <div class="opacity-0 group-hover:opacity-100 absolute -top-10 bg-slate-900 text-white text-xs py-1 px-2 rounded pointer-events-none transition-opacity">
                            {{ $height * 120 }} Views
                        </div>
                        <div class="w-full bg-orange-100 rounded-t-sm relative flex justify-end flex-col group-hover:bg-orange-200 transition-colors" style="height: {{ $height }}%">
                            <div class="w-full bg-orange-500 rounded-t-sm shadow-[0_0_10px_rgba(234,88,12,0.4)]" style="height: 100%"></div>
                        </div>
                        <span class="text-xs text-gray-500 mt-2">{{ $days[$index] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Real-Time Visitors Widget --}}
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden flex flex-col">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 opacity-10">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-1 relative z-10 flex items-center">
                    <span class="w-2.5 h-2.5 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                    Real-Time Visitors
                </h3>
                <p class="text-slate-400 text-sm mb-6 relative z-10">Currently active on the site</p>
                
                <div class="flex-1 flex items-center justify-center relative z-10 mb-6">
                    <div class="text-7xl font-extrabold text-white tracking-tighter drop-shadow-md">
                        342
                    </div>
                </div>

                <div class="space-y-4 relative z-10 mt-auto">
                    <div>
                        <div class="flex justify-between text-xs text-slate-300 mb-1">
                            <span>Desktop</span>
                            <span>65%</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5">
                            <div class="bg-blue-400 h-1.5 rounded-full" style="width: 65%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-300 mb-1">
                            <span>Mobile</span>
                            <span>30%</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5">
                            <div class="bg-orange-400 h-1.5 rounded-full" style="width: 30%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-300 mb-1">
                            <span>Tablet</span>
                            <span>5%</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5">
                            <div class="bg-purple-400 h-1.5 rounded-full" style="width: 5%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            {{-- Latest News Table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 lg:col-span-2 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-slate-900">Latest News</h3>
                    <a href="#" class="text-sm font-medium text-orange-600 hover:text-orange-700">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-400 uppercase bg-gray-50/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Title</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Author</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Status</th>
                                <th scope="col" class="px-6 py-3 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $mockNews = [
                                    ['title' => 'Global Markets Rally Amid Tech Boom', 'author' => 'Sarah Smith', 'status' => 'Published', 'color' => 'green'],
                                    ['title' => 'Senate Passes Infrastructure Bill', 'author' => 'John Doe', 'status' => 'Pending', 'color' => 'orange'],
                                    ['title' => 'New AI Model Released', 'author' => 'Alice Tech', 'status' => 'Draft', 'color' => 'gray'],
                                    ['title' => 'Local Team Wins Championship', 'author' => 'Mike Sport', 'status' => 'Published', 'color' => 'green'],
                                ];
                            @endphp
                            @foreach($mockNews as $news)
                            <tr class="bg-white border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-slate-900 w-1/2">
                                    <div class="line-clamp-1">{{ $news['title'] }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($news['author']) }}&background=random&size=24" class="rounded-full mr-2">
                                        {{ $news['author'] }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-{{ $news['color'] }}-100 text-{{ $news['color'] }}-700 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                                        {{ $news['status'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button class="text-gray-400 hover:text-orange-600 transition-colors mr-2"><svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></button>
                                    <button class="text-gray-400 hover:text-blue-600 transition-colors"><svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Quick Actions Panel --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-6 border-b border-gray-100 pb-4">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-4">
                    <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-orange-50 hover:border-orange-100 hover:text-orange-600 transition-colors group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-orange-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-orange-600">Add News</span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-blue-50 hover:border-blue-100 hover:text-blue-600 transition-colors group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-blue-600">Upload Media</span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-green-50 hover:border-green-100 hover:text-green-600 transition-colors group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-green-600">Category</span>
                    </button>
                    <button class="flex flex-col items-center justify-center p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-purple-50 hover:border-purple-100 hover:text-purple-600 transition-colors group">
                        <svg class="w-6 h-6 text-gray-400 group-hover:text-purple-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        <span class="text-xs font-semibold text-gray-600 group-hover:text-purple-600">Breaking</span>
                    </button>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
