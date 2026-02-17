@extends('layouts.app')
@section('title', 'Settings')
@section('header')
    <h1 class="text-lg font-semibold text-white">Business Settings</h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('settings.update') }}" class="max-w-2xl">
        @csrf @method('PUT')

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4 mb-6">
                <ul class="text-sm text-red-400 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="space-y-6">
            <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                <div class="px-6 py-4 border-b border-white/5">
                    <h2 class="font-semibold text-white">Business Profile</h2>
                    <p class="text-xs text-zinc-500 mt-1">This information appears on your invoices.</p>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Business Name *</label>
                        <input type="text" name="business_name" value="{{ old('business_name', $profile->business_name ?? '') }}" required class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Email</label>
                            <input type="email" name="business_email" value="{{ old('business_email', $profile->business_email ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Phone</label>
                            <input type="text" name="business_phone" value="{{ old('business_phone', $profile->business_phone ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Address</label>
                        <input type="text" name="address" value="{{ old('address', $profile->address ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">City</label>
                            <input type="text" name="city" value="{{ old('city', $profile->city ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">State</label>
                            <input type="text" name="state" value="{{ old('state', $profile->state ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">ZIP</label>
                            <input type="text" name="zip" value="{{ old('zip', $profile->zip ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Tax ID</label>
                            <input type="text" name="tax_id" value="{{ old('tax_id', $profile->tax_id ?? '') }}" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-white text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="EIN or Tax Number">
                        </div>
                        <div>
                            <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Currency</label>
                            <select name="currency" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="USD" {{ ($profile->currency ?? 'USD') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                                <option value="EUR" {{ ($profile->currency ?? '') === 'EUR' ? 'selected' : '' }}>EUR (&euro;)</option>
                                <option value="GBP" {{ ($profile->currency ?? '') === 'GBP' ? 'selected' : '' }}>GBP (&pound;)</option>
                                <option value="CAD" {{ ($profile->currency ?? '') === 'CAD' ? 'selected' : '' }}>CAD ($)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-zinc-900/50 border border-white/5 rounded-xl">
                <div class="px-6 py-4 border-b border-white/5">
                    <h2 class="font-semibold text-white">Defaults</h2>
                    <p class="text-xs text-zinc-500 mt-1">Default notes and terms for new invoices.</p>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Default Notes</label>
                        <textarea name="default_notes" rows="2" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('default_notes', $profile->default_notes ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-zinc-500 uppercase tracking-wider mb-2">Default Terms</label>
                        <textarea name="default_terms" rows="2" class="w-full bg-zinc-950/50 border-zinc-800 rounded-lg text-zinc-300 text-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('default_terms', $profile->default_terms ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="mt-6 px-6 py-2.5 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-semibold rounded-lg transition">Save Settings</button>
    </form>
@endsection
