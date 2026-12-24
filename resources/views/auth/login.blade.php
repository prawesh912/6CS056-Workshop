<x-layouts.app title="Login">
    <div class="card" style="max-width:440px;margin:0 auto;">
        <h1>Log in</h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Password" name="password" type="password" />
            <div class="form-group">
                <label style="font-weight:normal;">
                    <input type="checkbox" name="remember" value="1" style="width:auto;"> Remember me
                </label>
            </div>
            <button type="submit" class="btn">Log in</button>
            <a href="{{ route('register') }}" class="btn btn-secondary">Create an account</a>
        </form>
    </div>
</x-layouts.app>
