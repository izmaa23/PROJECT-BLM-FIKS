<div class="topbar animate-fade-in">
    <div class="search-wrapper">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text"
            id="{{ $searchId ?? 'topbar-search' }}"
            placeholder="{{ $searchPlaceholder ?? 'Cari...' }}"
            @if(!empty($searchOnkeyup)) onkeyup="{{ $searchOnkeyup }}" @endif
            autocomplete="off">
    </div>
    <div class="topbar-right">
        @include('partials.notification-bell')
        <div class="profile">
            <div class="profile-info">
                <strong>{{ session('user_name', 'Guest') }}</strong>
                <span>{{ ucfirst(session('user_role', 'Belum Login')) }}</span>
            </div>
            <div class="profile-avatar">
                <img src="{{ $userAvatarUrl }}" alt="User">
            </div>
        </div>
    </div>
</div>