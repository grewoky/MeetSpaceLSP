@include('partials.admin-icon-sprite')

<div class="admin-shell d-lg-flex">
    @include('partials.admin-sidebar')

    <div class="admin-main">
        @include('partials.admin-topbar')
        {{ $slot }}
    </div>
</div>
