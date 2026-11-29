@include('partials.employee-icon-sprite')

<div class="employee-shell d-lg-flex">
    @include('partials.employee-sidebar')

    <div class="employee-main">
        @include('partials.employee-topbar')
        {{ $slot }}
    </div>
</div>
