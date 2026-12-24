<x-layouts.app title="Login">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Log in</h1>
        <p class="mt-1 text-sm text-gray-500">Sign in to manage courses and students.</p>

        <form action="{{ route('login') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <x-form-input label="Email" name="email" type="email" placeholder="you@example.com" />
            <x-form-input label="Password" name="password" type="password" placeholder="Enter your password" />
            <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Remember me
            </label>
            <div class="pt-2 flex flex-col gap-3">
                <button type="submit" class="w-full px-4 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer transition">
                    Log in
                </button>
                <p class="text-center text-sm text-gray-600">
                    New here?
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Create an account</a>
                </p>
            </div>
        </form>
    </div>
</x-layouts.app>
