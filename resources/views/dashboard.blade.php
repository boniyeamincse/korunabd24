<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Welcome Banner --}}
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-400 rounded-2xl p-6 text-white flex items-center justify-between shadow">
                <div>
                    <h3 class="text-2xl font-bold">Welcome back, {{ $user->name }}! 👋</h3>
                    <p class="text-indigo-100 mt-1 text-sm">
                        {{ now()->format('l, F j, Y') }}
                        @if($user->getRoleNames()->isNotEmpty())
                            &bull; Role:
                            @foreach($user->getRoleNames() as $role)
                                <span class="bg-white/20 px-2 py-0.5 rounded text-xs font-semibold uppercase">{{ $role }}</span>
                            @endforeach
                        @endif
                    </p>
                </div>
                <div class="hidden sm:block text-6xl opacity-30">📰</div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xl">👥</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Total Users</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xl">✅</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['verified_users'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Verified Users</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 text-xl">🆕</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['users_today'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">New Today</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 text-xl">📅</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['users_this_week'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">This Week</p>
                    </div>
                </div>
            </div>

            {{-- Placeholder Stats for future modules --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach([
                    ['📰', 'Total News', '—', 'blue'],
                    ['💬', 'Comments', '—', 'pink'],
                    ['👁️', 'Visitors Today', '—', 'teal'],
                    ['🔥', 'Trending News', '—', 'orange'],
                ] as [$icon, $label, $value, $color])
                <div class="bg-white rounded-xl shadow p-5 flex items-center gap-4 opacity-60">
                    <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-xl">{{ $icon }}</div>
                    <div>
                        <p class="text-2xl font-bold text-gray-400">{{ $value }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $label }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="grid sm:grid-cols-3 gap-6">

                {{-- Recent Users --}}
                <div class="sm:col-span-2 bg-white rounded-xl shadow">
                    <div class="px-6 py-4 border-b flex items-center justify-between">
                        <h4 class="font-semibold text-gray-800">Recent Users</h4>
                        @hasrole('admin')
                        <a href="{{ route('admin.users.index') }}" class="text-xs text-indigo-600 hover:underline">View all →</a>
                        @endhasrole
                    </div>
                    <div class="divide-y">
                        @forelse($recent_users as $u)
                        <div class="px-6 py-3 flex items-center gap-3">
                            @if($u->avatar)
                                <img src="{{ asset('storage/' . $u->avatar) }}" class="w-9 h-9 rounded-full object-cover">
                            @else
                                <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ $u->name }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $u->email }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @foreach($u->roles as $role)
                                    <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded">{{ $role->name }}</span>
                                @endforeach
                                @if($u->two_factor_enabled)
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">2FA</span>
                                @endif
                            </div>
                            <span class="text-xs text-gray-400 shrink-0">{{ $u->created_at->diffForHumans() }}</span>
                        </div>
                        @empty
                        <div class="px-6 py-6 text-center text-sm text-gray-400">No users yet.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="bg-white rounded-xl shadow">
                    <div class="px-6 py-4 border-b">
                        <h4 class="font-semibold text-gray-800">Quick Links</h4>
                    </div>
                    <div class="p-4 space-y-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-50 text-sm text-gray-700 font-medium transition">
                            <span class="text-lg">👤</span> My Profile
                        </a>
                        @hasrole('admin')
                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-50 text-sm text-gray-700 font-medium transition">
                            <span class="text-lg">👥</span> Manage Users
                        </a>
                        <a href="{{ route('admin.roles.index') }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-50 text-sm text-gray-700 font-medium transition">
                            <span class="text-lg">🛡️</span> Manage Roles
                        </a>
                        <a href="{{ route('admin.permissions.index') }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-50 text-sm text-gray-700 font-medium transition">
                            <span class="text-lg">🔑</span> Permissions
                        </a>
                        @endhasrole
                        @if(!auth()->user()->two_factor_enabled)
                        <a href="{{ route('two-factor.setup') }}"
                           class="flex items-center gap-3 p-3 rounded-lg hover:bg-yellow-50 text-sm text-yellow-700 font-medium transition border border-yellow-200">
                            <span class="text-lg">🔐</span> Enable 2FA
                        </a>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Coming Soon Modules --}}
            <div class="bg-white rounded-xl shadow p-6">
                <h4 class="font-semibold text-gray-800 mb-4">Upcoming Modules</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach([
                        '📰 News Management',
                        '🗂️ Categories & Tags',
                        '💬 Comments System',
                        '📊 Visitor Analytics',
                        '📢 Advertisement',
                        '📧 Newsletter',
                        '🔔 Notifications',
                        '🌐 SEO Management',
                    ] as $module)
                    <div class="flex items-center gap-2 text-sm text-gray-500 bg-gray-50 rounded-lg px-3 py-2">
                        <span>{{ $module }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

