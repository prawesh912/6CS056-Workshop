<x-layouts.app title="Register">
    <div class="card" style="max-width:440px;margin:0 auto;">
        <h1>Create an account</h1>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <x-form-input label="Confirm Password" name="password_confirmation" type="password" />
            <button type="submit" class="btn">Register</button>
            <a href="{{ route('login') }}" class="btn btn-secondary">Already have an account?</a>
        </form>
    </div>
</x-layouts.app>
