<x-layouts.app title="Register">

    <div class="mx-auto mt-8 max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-md sm:p-8">

        <h1 class="mb-2 text-center text-3xl font-bold text-gray-800">
            Register
        </h1>

        <p class="mb-6 text-center text-gray-500">
            Create your Training Institute account.
        </p>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                autocomplete="name"
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                autocomplete="email"
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                autocomplete="new-password"
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                autocomplete="new-password"
            />

            <button
                type="submit"
                class="mt-2 w-full rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 transition"
            >
                Register
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already registered?

            <a href="{{ route('login') }}"
               class="font-medium text-blue-600 hover:underline">
                Login
            </a>
        </p>

    </div>

</x-layouts.app>
