<x-layouts.app title="Register">
    <h1>Register</h1>

    @if ($errors->any())
        <div class="validation-summary" role="alert">
            <strong>Please correct the following errors:</strong>
        </div>
    @endif

    <form class="form" method="POST" action="{{ route('register') }}">
        @csrf

        <x-form-input name="name" label="Name" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />
        <x-form-input name="password_confirmation" label="Password Confirmation" type="password" />

        <div class="form-actions">
            <button type="submit" class="button">Register</button>
            <a class="button button-secondary" href="{{ route('login') }}">Login</a>
        </div>
    </form>
</x-layouts.app>
