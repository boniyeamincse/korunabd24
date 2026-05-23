<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
            Advanced Settings
        </h2>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 border-b border-green-100 font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 text-red-700 p-4 border-b border-red-100 font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 border-b border-gray-100" x-data="{ tab: 'general' }">
            
            {{-- Sidebar Tabs --}}
            <div class="md:col-span-1 border-r border-gray-100 bg-gray-50/50 p-4 space-y-1 h-[600px] overflow-y-auto">
                <button type="button" @click="tab = 'general'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'general', 'text-gray-600 hover:bg-gray-100': tab !== 'general' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">⚙️</span> 1. General Settings
                </button>
                <button type="button" @click="tab = 'seo'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'seo', 'text-gray-600 hover:bg-gray-100': tab !== 'seo' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🔍</span> 2. SEO Settings
                </button>
                <button type="button" @click="tab = 'social'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'social', 'text-gray-600 hover:bg-gray-100': tab !== 'social' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🌐</span> 3. Social Media
                </button>
                <button type="button" @click="tab = 'identity'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'identity', 'text-gray-600 hover:bg-gray-100': tab !== 'identity' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🖼️</span> 4. Website Identity
                </button>
                <button type="button" @click="tab = 'smtp'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'smtp', 'text-gray-600 hover:bg-gray-100': tab !== 'smtp' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">📧</span> 5. Email Settings
                </button>
                <button type="button" @click="tab = 'security'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'security', 'text-gray-600 hover:bg-gray-100': tab !== 'security' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🔐</span> 6. Security Settings
                </button>
                <button type="button" @click="tab = 'maintenance'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'maintenance', 'text-gray-600 hover:bg-gray-100': tab !== 'maintenance' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🛠️</span> 7. Maintenance Mode
                </button>
                <button type="button" @click="tab = 'cache'" :class="{ 'bg-white text-orange-600 shadow-sm ring-1 ring-gray-200': tab === 'cache', 'text-gray-600 hover:bg-gray-100': tab !== 'cache' }" class="w-full text-left px-4 py-2.5 rounded-lg font-medium text-sm transition-all flex items-center">
                    <span class="mr-2">🚀</span> 8. Cache & Performance
                </button>
            </div>

            {{-- Tab Content --}}
            <div class="md:col-span-3 p-6 h-[600px] overflow-y-auto">
                
                {{-- Global Settings Form (Covers tabs 1-6) --}}
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" id="mainSettingsForm">
                    @csrf
                    @method('PUT')

                    {{-- 1. General Tab --}}
                    <div x-show="tab === 'general'" x-transition.opacity>
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">General Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website Name</label>
                                <input type="text" name="site_name" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['site_name'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website Title</label>
                                <input type="text" name="site_title" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['site_title'] ?? '' }}">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Website Description</label>
                                <textarea name="site_description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm">{{ $settings['site_description'] ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Timezone</label>
                                <input type="text" name="timezone" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['timezone'] ?? 'UTC' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                                <select name="language" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="en" {{ ($settings['language'] ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="bn" {{ ($settings['language'] ?? '') == 'bn' ? 'selected' : '' }}>Bangla</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date Format</label>
                                <input type="text" name="date_format" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['date_format'] ?? 'Y-m-d' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Default Theme</label>
                                <select name="theme" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="light" {{ ($settings['theme'] ?? 'light') == 'light' ? 'selected' : '' }}>Light</option>
                                    <option value="dark" {{ ($settings['theme'] ?? '') == 'dark' ? 'selected' : '' }}>Dark</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 2. SEO Tab --}}
                    <div x-show="tab === 'seo'" x-transition.opacity style="display: none;">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">SEO Settings</h3>
                        <div class="space-y-5 max-w-3xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Default Meta Title</label>
                                <input type="text" name="seo_meta_title" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['seo_meta_title'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Default Meta Description</label>
                                <textarea name="seo_meta_description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm">{{ $settings['seo_meta_description'] ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                                <input type="text" name="seo_meta_keywords" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['seo_meta_keywords'] ?? '' }}">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Analytics ID</label>
                                    <input type="text" name="ga_id" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['ga_id'] ?? '' }}" placeholder="G-XXXXXXXXXX">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Google Search Console ID</label>
                                    <input type="text" name="gsc_id" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['gsc_id'] ?? '' }}">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sitemap Auto Generate</label>
                                <select name="sitemap_auto" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="1" {{ ($settings['sitemap_auto'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                    <option value="0" {{ ($settings['sitemap_auto'] ?? '') == '0' ? 'selected' : '' }}>Disabled</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Social Tab --}}
                    <div x-show="tab === 'social'" x-transition.opacity style="display: none;">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Social Media Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Facebook Page URL</label>
                                <input type="url" name="social_facebook" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_facebook'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Twitter/X URL</label>
                                <input type="url" name="social_twitter" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_twitter'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                                <input type="url" name="social_instagram" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_instagram'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">YouTube Channel URL</label>
                                <input type="url" name="social_youtube" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_youtube'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Telegram Channel URL</label>
                                <input type="url" name="social_telegram" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_telegram'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                                <input type="text" name="social_whatsapp" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['social_whatsapp'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    {{-- 4. Identity Tab --}}
                    <div x-show="tab === 'identity'" x-transition.opacity style="display: none;">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Website Identity</h3>
                        <div class="space-y-8 max-w-3xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo Upload</label>
                                    @if(isset($settings['site_logo']))
                                        <div class="mb-4 p-4 bg-gray-50 border rounded-lg inline-block">
                                            <img src="{{ Storage::url($settings['site_logo']) }}" alt="Logo" class="h-10 object-contain">
                                        </div>
                                    @endif
                                    <input type="file" name="site_logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Favicon Upload</label>
                                    @if(isset($settings['site_favicon']))
                                        <div class="mb-4 p-4 bg-gray-50 border rounded-lg inline-block">
                                            <img src="{{ Storage::url($settings['site_favicon']) }}" alt="Favicon" class="h-10 w-10 object-contain">
                                        </div>
                                    @endif
                                    <input type="file" name="site_favicon" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Footer Logo</label>
                                    @if(isset($settings['footer_logo']))
                                        <div class="mb-4 p-4 bg-gray-50 border rounded-lg inline-block">
                                            <img src="{{ Storage::url($settings['footer_logo']) }}" alt="Footer Logo" class="h-10 object-contain">
                                        </div>
                                    @endif
                                    <input type="file" name="footer_logo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Image Watermark</label>
                                    @if(isset($settings['watermark']))
                                        <div class="mb-4 p-4 bg-gray-50 border rounded-lg inline-block">
                                            <img src="{{ Storage::url($settings['watermark']) }}" alt="Watermark" class="h-10 object-contain">
                                        </div>
                                    @endif
                                    <input type="file" name="watermark" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 5. SMTP Tab --}}
                    <div x-show="tab === 'smtp'" x-transition.opacity style="display: none;">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Email Settings (SMTP)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Host</label>
                                <input type="text" name="smtp_host" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_host'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Port</label>
                                <input type="text" name="smtp_port" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_port'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Username</label>
                                <input type="text" name="smtp_username" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_username'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">SMTP Password</label>
                                <input type="password" name="smtp_password" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_password'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Encryption (TLS/SSL)</label>
                                <select name="smtp_encryption" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="tls" {{ ($settings['smtp_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' }}>TLS</option>
                                    <option value="ssl" {{ ($settings['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                </select>
                            </div>
                            <div></div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">From Email</label>
                                <input type="email" name="smtp_from_email" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_from_email'] ?? '' }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">From Name</label>
                                <input type="text" name="smtp_from_name" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['smtp_from_name'] ?? '' }}">
                            </div>
                        </div>
                    </div>

                    {{-- 6. Security Tab --}}
                    <div x-show="tab === 'security'" x-transition.opacity style="display: none;">
                        <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Security Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Enable Two Factor Auth</label>
                                <select name="security_2fa" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="0" {{ ($settings['security_2fa'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                                    <option value="1" {{ ($settings['security_2fa'] ?? '') == '1' ? 'selected' : '' }}>Enabled</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Login Attempt Limit</label>
                                <input type="number" name="security_login_limit" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['security_login_limit'] ?? '5' }}">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">IP Blocking (Comma Separated)</label>
                                <textarea name="security_ip_blocking" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm">{{ $settings['security_ip_blocking'] ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Admin Login Logs</label>
                                <select name="security_admin_logs" class="w-full border-gray-300 rounded-lg shadow-sm">
                                    <option value="1" {{ ($settings['security_admin_logs'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                    <option value="0" {{ ($settings['security_admin_logs'] ?? '') == '0' ? 'selected' : '' }}>Disabled</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Auto Logout Timer (Minutes)</label>
                                <input type="number" name="security_auto_logout" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['security_auto_logout'] ?? '120' }}">
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic form submit button --}}
                    <div x-show="['general', 'seo', 'social', 'identity', 'smtp', 'security'].includes(tab)" class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="bg-orange-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-orange-700 transition-colors shadow-sm">
                            Save Configuration
                        </button>
                    </div>
                </form>

                {{-- 7. Maintenance Mode Tab (Distinct Form) --}}
                <div x-show="tab === 'maintenance'" x-transition.opacity style="display: none;">
                    <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Maintenance Mode</h3>
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST" class="max-w-2xl space-y-6">
                        @csrf
                        <div class="p-4 rounded-lg border {{ app()->isDownForMaintenance() ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200' }}">
                            <p class="font-bold {{ app()->isDownForMaintenance() ? 'text-red-700' : 'text-green-700' }}">
                                Status: {{ app()->isDownForMaintenance() ? 'Site is currently OFFLINE (Maintenance Mode)' : 'Site is currently ONLINE' }}
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Maintenance Toggle</label>
                            <select name="maintenance_mode" class="w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="0" {{ !app()->isDownForMaintenance() ? 'selected' : '' }}>Disable Maintenance Mode (Online)</option>
                                <option value="1" {{ app()->isDownForMaintenance() ? 'selected' : '' }}>Enable Maintenance Mode (Offline)</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Maintenance Message</label>
                            <textarea name="maintenance_message" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm">{{ $settings['maintenance_message'] ?? 'We are currently undergoing scheduled maintenance. Please check back soon.' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Allowed IPs (Bypass Maintenance)</label>
                            <input type="text" name="maintenance_allowed_ips" class="w-full border-gray-300 rounded-lg shadow-sm" value="{{ $settings['maintenance_allowed_ips'] ?? '' }}" placeholder="127.0.0.1, 192.168.1.1">
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-gray-800 transition-colors shadow-sm">
                                Update Maintenance Status
                            </button>
                        </div>
                    </form>
                </div>

                {{-- 8. Cache & Performance Tab (Distinct Actions) --}}
                <div x-show="tab === 'cache'" x-transition.opacity style="display: none;">
                    <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Cache & Performance</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-3xl mb-8">
                        <form action="{{ route('admin.settings.cache') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="cache">
                            <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-orange-500 hover:shadow-sm transition-all text-left group bg-white">
                                <h4 class="font-bold text-gray-800 group-hover:text-orange-600">Clear Application Cache</h4>
                                <p class="text-xs text-gray-500 mt-1">Clears the application cache (cache:clear).</p>
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.cache') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="config">
                            <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-blue-500 hover:shadow-sm transition-all text-left group bg-white">
                                <h4 class="font-bold text-gray-800 group-hover:text-blue-600">Clear Config Cache</h4>
                                <p class="text-xs text-gray-500 mt-1">Clears the configuration cache (config:clear).</p>
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.cache') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="route">
                            <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-green-500 hover:shadow-sm transition-all text-left group bg-white">
                                <h4 class="font-bold text-gray-800 group-hover:text-green-600">Clear Route Cache</h4>
                                <p class="text-xs text-gray-500 mt-1">Clears the route cache (route:clear).</p>
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.cache') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="view">
                            <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-purple-500 hover:shadow-sm transition-all text-left group bg-white">
                                <h4 class="font-bold text-gray-800 group-hover:text-purple-600">Clear View Cache</h4>
                                <p class="text-xs text-gray-500 mt-1">Clears the compiled view files (view:clear).</p>
                            </button>
                        </form>

                        <form action="{{ route('admin.settings.cache') }}" method="POST" class="md:col-span-2">
                            @csrf
                            <input type="hidden" name="type" value="optimize">
                            <button class="w-full p-4 border border-gray-200 rounded-xl bg-gray-900 text-white hover:bg-black hover:shadow-md transition-all text-left flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold">Optimize Website</h4>
                                    <p class="text-xs text-gray-400 mt-1">Caches config, routes, and views for production (optimize).</p>
                                </div>
                                <span class="font-bold">🚀</span>
                            </button>
                        </form>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 mb-6 border-b pb-2">Robots.txt Editor</h3>
                    <form action="{{ route('admin.settings.robots') }}" method="POST" class="max-w-3xl space-y-4">
                        @csrf
                        <div>
                            <textarea name="robots_content" rows="6" class="w-full border-gray-300 font-mono text-sm rounded-lg shadow-sm bg-gray-50">{{ file_exists(public_path('robots.txt')) ? file_get_contents(public_path('robots.txt')) : "User-agent: *\nDisallow:" }}</textarea>
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition-colors shadow-sm">
                            Save Robots.txt
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>
