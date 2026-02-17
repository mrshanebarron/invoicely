@extends('layouts.app')
@section('title', 'Clients')
@section('header')
    <h1 class="text-lg font-semibold text-white">Clients</h1>
@endsection
@section('actions')
    <a href="{{ route('clients.create') }}" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-medium rounded-lg transition">Add Client</a>
@endsection

@section('content')
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($clients as $client)
            <div class="bg-zinc-900/50 border border-white/5 rounded-xl p-5 hover:border-white/10 transition">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-medium text-white">{{ $client->name }}</h3>
                        @if($client->company)
                            <p class="text-sm text-zinc-500">{{ $client->company }}</p>
                        @endif
                    </div>
                    <div class="flex gap-1">
                        <a href="{{ route('clients.edit', $client) }}" class="p-1.5 text-zinc-600 hover:text-indigo-400 transition" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                        </a>
                    </div>
                </div>
                @if($client->email)
                    <p class="text-xs text-zinc-500 mb-1">{{ $client->email }}</p>
                @endif
                @if($client->phone)
                    <p class="text-xs text-zinc-600 mb-3">{{ $client->phone }}</p>
                @endif
                <div class="flex items-center justify-between pt-3 border-t border-white/5">
                    <div>
                        <span class="text-xs text-zinc-600">{{ $client->invoices_count }} invoices</span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-medium {{ $client->outstanding > 0 ? 'text-amber-400' : 'text-zinc-500' }}">${{ number_format($client->total_billed, 0) }}</span>
                        <span class="text-xs text-zinc-600"> billed</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 lg:col-span-3 py-16 text-center">
                <div class="w-16 h-16 bg-zinc-900/50 border border-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                </div>
                <p class="text-zinc-500 mb-4">No clients yet.</p>
                <a href="{{ route('clients.create') }}" class="inline-flex px-4 py-2 bg-indigo-500 hover:bg-indigo-400 text-white text-sm font-medium rounded-lg transition">Add Your First Client</a>
            </div>
        @endforelse
    </div>

    @if($clients->hasPages())
        <div class="mt-6">{{ $clients->links() }}</div>
    @endif
@endsection
