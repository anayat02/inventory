@php
    $menuUser = auth()->user();
    $isVisible = function ($item) use ($menuUser) {
        return $menuUser
            && (empty($item['admin']) || $menuUser->hasRole('admin'))
            && (empty($item['permission']) || $menuUser->can($item['permission']));
    };
@endphp

<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    @foreach (config('role_menu') as $item)
        @if (isset($item['items']))
            @php
                $children = collect($item['items'])->filter($isVisible);
            @endphp
            @if ($children->isNotEmpty())
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi {{ $item['icon'] }} mr-1"></i>
                        <p>{{ $item['label'] }} <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview" style="margin-left: 12px;">
                        @foreach ($children as $child)
                            <li class="nav-item">
                                <a href="{{ route($child['route']) }}" class="nav-link {{ request()->routeIs($child['route']) ? 'active' : '' }}">
                                    <i class="bi {{ $child['icon'] }} mr-1"></i>
                                    <p>{{ $child['label'] }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endif
        @elseif ($isVisible($item))
            <li class="nav-item">
                <a href="{{ isset($item['route']) ? route($item['route']) : $item['url'] }}"
                   class="nav-link {{ isset($item['route']) && request()->routeIs($item['route']) ? 'active' : '' }}">
                    <i class="bi {{ $item['icon'] }} mr-1"></i>
                    <p>{{ $item['label'] }}</p>
                </a>
            </li>
        @endif
    @endforeach
</ul>
