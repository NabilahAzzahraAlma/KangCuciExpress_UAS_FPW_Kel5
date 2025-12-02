
<!-- <form method="POST" action="{{ route('logout') }}">
    @csrf
     <button type="submit" class="text-red-600 hover:text-red-800">
        {{ __('Log Out') }}
    </button>
</form> -->
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="text-red-600 hover:text-red-800">
        Logout
    </button>
</form>
