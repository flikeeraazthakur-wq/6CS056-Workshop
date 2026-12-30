<x-layouts.app title="Login">
    <h1>Login</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />

        <div class="form-actions">
            <button type="submit" class="button">Login</button>
            <a class="button button-secondary" href="{{ route('register') }}">Register</a>
        </div>
    </form>
</x-layouts.app>
