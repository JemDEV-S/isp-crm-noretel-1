<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center">
            <div class="logo-initial">N</div>
            <div class="sidebar-brand-text">NorETEL CRM</div>
        </div>
        <button type="button" id="sidebarCollapseBtn" class="btn btn-sm btn-dark d-md-none">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="sidebar-divider"></div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('core.dashboard') ? 'active' : '' }}"
               href="{{ route('core.dashboard') }}">
               <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-divider"></div>

    @if(isset($navigation) && !empty($navigation))
        @foreach($navigation as $group => $modules)
            @php
                $groupTitles = [
                    'core' => 'Sistema',
                    'billing' => 'Facturación',
                    'operations' => 'Operaciones',
                    'other' => 'Otros'
                ];
                $groupIcons = [
                    'core' => 'fas fa-cogs',
                    'billing' => 'fas fa-file-invoice-dollar',
                    'operations' => 'fas fa-tasks',
                    'other' => 'fas fa-folder'
                ];
            @endphp

            <div class="sidebar-module-group">
                <div class="sidebar-module-title">
                    <i class="{{ $groupIcons[$group] ?? 'fas fa-folder' }}"></i> {{ $groupTitles[$group] ?? ucfirst($group) }}
                </div>
                <ul class="nav flex-column">
                    @foreach($modules as $moduleName => $module)
                        @foreach($module['items'] as $item)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs($item['active_pattern']) ? 'active' : '' }}"
                                   href="{{ route($item['route']) }}">
                                   <i class="{{ $item['icon'] }}"></i> {{ $item['name'] }}
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif

    <div class="sidebar-divider"></div>

    <div class="sidebar-footer">
        <p>© {{ date('Y') }} NorETEL CRM v1.0</p>
    </div>
</nav>
