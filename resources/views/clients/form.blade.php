@extends('layouts.app')
@section('title', isset($client) ? 'Edit Client' : 'New Client')
@section('header')
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('clients.index') }}" class="text-zinc-500 hover:text-zinc-300">Clients</a>
        <svg class="w-4 h-4 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="font-semibold text-white">{{ isset($client) ? 'Edit ' . $client->name : 'New Client' }}</span>
    </div>
@endsection

@section('content')
    <form method="POST" action="{{ isset($client) ? route('clients.update', $client) : route('clients.store') }}" class="max-w-2xl">
        @csrf
        @if(isset($client)) @method('PUT') @endif

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6">
                <ul class="text-sm text-red-400 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
            <div class="px-6 py-4 border-b border-white/5">
                <h2 class="font-semibold text-white">Client Information</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Name *</label>
                        <input type="text" name="name" value="{{ old('name', $client->name ?? '') }}" required class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Company</label>
                        <input type="text" name="company" value="{{ old('company', $client->company ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $client->email ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Address</label>
                    <input type="text" name="address" value="{{ old('address', $client->address ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">City</label>
                        <input type="text" name="city" value="{{ old('city', $client->city ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">State</label>
                        <input type="text" name="state" value="{{ old('state', $client->state ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">ZIP</label>
                        <input type="text" name="zip" value="{{ old('zip', $client->zip ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 mt-6">
            <button type="submit" class="px-6 py-2.5 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold rounded-lg transition">
                {{ isset($client) ? 'Update Client' : 'Create Client' }}
            </button>
            <a href="{{ route('clients.index') }}" class="px-6 py-2.5 bg-white/5 border border-white/10 hover:bg-white/10 text-zinc-300 text-sm font-medium rounded-lg transition">Cancel</a>
        </div>
    </form>
@endsection
