<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900">Create an account</h1>
        <p class="mt-1 text-sm text-gray-500">Register as a staff member to manage institute records.</p>

        <form action="{{ route('register') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <x-form-input label="Name" name="name" placeholder="Your full name" />
            <x-form-input label="Email" name="email" type="email" placeholder="you@example.com" />
            <x-form-input label="Password" name="password" type="password" placeholder="Minimum 8 characters" />
            <x-form-input label="Confirm Password" name="password_confirmation" type="password" placeholder="Repeat password" />
            <div class="pt-2 flex flex-col gap-3">
                <button type="submit" class="w-full px-4 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer transition">
                    Register
                </button>
                <p class="text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Log in</a>
                </p>
            </div>
        </form>
    </div>
</x-layouts.app>
