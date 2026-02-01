<x-app-layout title="Users">
    <x-slot:heading>{{ $user->name }}</x-slot:heading>
    <div>{{ $user->email }}</div>
    <div>Registed at {{ $user->created_at->format('d F Y') }}</div>
</x-app-layout>
