<x-app-layout title="Edit User">
    <x-slot:heading>Edit User: {{ $user->name }}</x-slot:heading>
    <form action="/users{{ $user->id }}" method="post" class="space-y-6" novalidate>
        @csrf
        <div>
            <label for="name">Name</label>
            <input class="border px-4 py-2 rounded block mt-1" type="text" name="name" id="name">

            @error('name')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="name">Email</label>
            <input class="border px-4 py-2 rounded block mt-1" type="email" name="email" id="email">

            @error('email')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="name">Password</label>
            <input class="border px-4 py-2 rounded block mt-1" type="password" name="password" id="password">

            @error('password')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        <x-button>
            update
        </x-button>
    </form>

</x-app-layout>
