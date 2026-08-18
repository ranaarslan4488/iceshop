@extends('layouts.admin')
@section('title', 'Message from ' . $message->name)
@section('page_title', 'View Message')

@section('content')

<div class="max-w-3xl">
    <a href="{{ route('admin.messages.index') }}" class="text-gray-500 hover:text-brand-primary text-sm mb-6 inline-flex items-center space-x-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        <span>Back to Messages</span>
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mt-2 space-y-6">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $message->name }}</h2>
                <p class="text-sm text-gray-400 mt-1">{{ $message->created_at->format('M d, Y \a\t h:i A') }}</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $message->status === 'new' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                {{ ucfirst($message->status) }}
            </span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-xl">
            @if($message->email)
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                    <a href="mailto:{{ $message->email }}" class="text-brand-primary hover:underline text-sm">{{ $message->email }}</a>
                </div>
            @endif
            @if($message->phone)
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Phone</p>
                    <a href="tel:{{ $message->phone }}" class="text-brand-primary hover:underline text-sm">{{ $message->phone }}</a>
                </div>
            @endif
        </div>

        @if($message->subject)
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Subject</p>
                <p class="text-gray-800 font-medium">{{ $message->subject }}</p>
            </div>
        @endif

        <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Message</p>
            <div class="text-gray-700 leading-relaxed whitespace-pre-line bg-gray-50 rounded-xl p-5 border border-gray-100">{{ $message->message }}</div>
        </div>

        <div class="flex items-center space-x-3 pt-4 border-t border-gray-100">
            @if($message->email)
                <a href="mailto:{{ $message->email }}" class="bg-gradient-to-r from-brand-primary to-pink-500 text-white px-6 py-2.5 rounded-xl font-semibold hover:shadow-lg transition-all cursor-pointer">
                    Reply via Email
                </a>
            @endif
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm cursor-pointer">Delete Message</button>
            </form>
        </div>
    </div>
</div>

@endsection
