
@guest
{{-- If you're not signed in, redirect to login page --}}
    @include('auth/login');
@else
    @include('welcome');
@endguest

