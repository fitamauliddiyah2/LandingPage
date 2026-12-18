<aside class="main-sidebar {{ config('adminlte.classes_sidebar', 'sidebar-dark-primary elevation-4') }}" style="display: flex; flex-direction: column; justify-content: space-between; height: 100vh; position: fixed; top: 0; bottom: 0; left: 0; z-index: 1038;">

    <div style="display: flex; flex-direction: column; flex-grow: 1; overflow: hidden;">
        {{-- Sidebar brand logo --}}
        @if(config('adminlte.logo_img_xl'))
            @include('adminlte::partials.common.brand-logo-xl')
        @else
            @include('adminlte::partials.common.brand-logo-xs')
        @endif

        {{-- Sidebar menu --}}
        <div class="sidebar" style="flex-grow: 1; overflow-y: auto;">
            <nav class="pt-2">
                <ul class="nav nav-pills nav-sidebar flex-column {{ config('adminlte.classes_sidebar_nav', '') }}"
                    data-widget="treeview" role="menu"
                    @if(config('adminlte.sidebar_nav_animation_speed') != 300)
                        data-animation-speed="{{ config('adminlte.sidebar_nav_animation_speed') }}"
                    @endif
                    @if(!config('adminlte.sidebar_nav_accordion'))
                        data-accordion="false"
                    @endif>
                    {{-- Configured sidebar links --}}
                    @each('adminlte::partials.sidebar.menu-item', $adminlte->menu('sidebar'), 'item')
                </ul>
            </nav>
        </div>
    </div>

    {{-- Profil Admin di bagian paling bawah sidebar --}}
    @auth
    <div class="user-profile-sidebar p-3" style="border-top: 1px solid rgba(255,255,255,0.12); background: rgba(0, 0, 0, 0.25);">
        <div class="d-flex align-items-center overflow-hidden" style="gap: 10px;">
            <div class="user-avatar rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; min-width: 36px; background: linear-gradient(135deg, #007bff, #6f42c1); font-size: 15px;">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="user-info text-truncate" style="line-height: 1.25;">
                <div class="text-white font-weight-bold text-truncate" style="font-size: 13px;">
                    {{ Auth::user()->name ?? 'Admin' }}
                </div>
                <div class="text-truncate" style="font-size: 11px; color: #cbd5e1;">
                    {{ Auth::user()->email ?? '' }}
                </div>
            </div>
        </div>
    </div>
    @endauth

</aside>
