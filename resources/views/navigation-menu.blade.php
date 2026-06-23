@if(Auth::check())
    @include('navigation.auth')
@else
    @include('navigation.guest')
@endif
</nav>
