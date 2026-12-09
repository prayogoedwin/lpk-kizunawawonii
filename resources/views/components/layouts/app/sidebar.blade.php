            <aside :class="{ 'w-full md:w-64': sidebarOpen, 'w-0 md:w-16 hidden md:block': !sidebarOpen }"
                class="bg-sidebar text-sidebar-foreground border-r border-gray-200 dark:border-gray-700 sidebar-transition overflow-hidden">
                <!-- Sidebar Content -->
                <div class="h-full flex flex-col">
                    <!-- Sidebar Menu -->
                    <nav class="flex-1 overflow-y-auto custom-scrollbar py-4">
                        <ul class="space-y-1 px-2">
                            <x-layouts.sidebar-link href="{{ route('dashboard') }}" icon='fas-house'
                                :active="request()->routeIs('dashboard*')">Dashboard</x-layouts.sidebar-link>

                            @if(auth()->user()->hasPermission('view-menus'))
                                <x-layouts.sidebar-link href="{{ route('admin.menus.index') }}" icon="fas-list"
                                    :active="request()->routeIs('admin.menus*')">Menu</x-layouts.sidebar-link>
                            @endif

                            @if(auth()->user()->hasPermission('view-pages'))
                                <x-layouts.sidebar-link href="{{ route('admin.pages.index') }}" icon="fas-file"
                                    :active="request()->routeIs('admin.pages*')">Halaman</x-layouts.sidebar-link>

                                <x-layouts.sidebar-two-level-link-parent title="Konten" icon="fas-folder"
                                    :active="request()->routeIs('admin.slides*') || request()->routeIs('admin.programs*') || request()->routeIs('admin.alur*') || request()->routeIs('admin.partners*') || request()->routeIs('admin.posts*') || request()->routeIs('admin.galleries*') || request()->routeIs('admin.contact*')">
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.slides.index') }}" icon="fas-images"
                                        :active="request()->routeIs('admin.slides*')">Slider</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.programs.index') }}" icon="fas-file"
                                        :active="request()->routeIs('admin.programs*')">Program</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.alur.index') }}" icon="fas-list"
                                        :active="request()->routeIs('admin.alur*')">Alur</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.partners.index') }}" icon="fas-building"
                                        :active="request()->routeIs('admin.partners*')">Kampus mitra</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.galleries.index') }}" icon="fas-image"
                                        :active="request()->routeIs('admin.galleries*')">Galeri</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.posts.index') }}" icon="fas-newspaper"
                                        :active="request()->routeIs('admin.posts*')">Blog</x-layouts.sidebar-two-level-link>
                                    <x-layouts.sidebar-two-level-link href="{{ route('admin.contact.edit') }}" icon="fas-phone"
                                        :active="request()->routeIs('admin.contact*')">Kontak</x-layouts.sidebar-two-level-link>
                                </x-layouts.sidebar-two-level-link-parent>

                                <x-layouts.sidebar-link href="{{ route('admin.seo.edit') }}" icon="fas-search"
                                    :active="request()->routeIs('admin.seo*')">Setting SEO</x-layouts.sidebar-link>
                            @endif

                            <x-layouts.sidebar-two-level-link-parent title="User Management" icon="fas-users"
                                :active="request()->routeIs('users*') || request()->routeIs('roles*') || request()->routeIs('permissions*')">
                                <x-layouts.sidebar-two-level-link href="{{ route('users.index') }}" icon='fas-user'
                                    :active="request()->routeIs('users*')">Users</x-layouts.sidebar-two-level-link>
                                <x-layouts.sidebar-two-level-link href="{{ route('roles.index') }}" icon='fas-shield'
                                    :active="request()->routeIs('roles*')">Roles</x-layouts.sidebar-two-level-link>
                                <x-layouts.sidebar-two-level-link href="{{ route('permissions.index') }}" icon='fas-key'
                                    :active="request()->routeIs('permissions*')">Permissions</x-layouts.sidebar-two-level-link>
                            </x-layouts.sidebar-two-level-link-parent>
                        </ul>
                    </nav>
                </div>
            </aside>
