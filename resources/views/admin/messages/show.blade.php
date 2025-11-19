@extends('layouts.admin')

@section('content')
    <h3 class="text-gray-700 text-3xl font-medium mb-6">Message Details</h3>

    <div class="w-full max-w-4xl mx-auto bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">From:</label>
            <p class="text-gray-900">{{ $message->name }} &lt;{{ $message->email }}&gt;</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
            <p class="text-gray-900">{{ $message->created_at->format('F d, Y H:i A') }}</p>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Message:</label>
            <div class="bg-gray-100 p-4 rounded text-gray-800 whitespace-pre-wrap">{{ $message->message }}</div>
        </div>

        <div class="flex items-center justify-between">
            <a href="mailto:{{ $message->email }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Reply via Email
            </a>
            <a class="inline-block align-baseline font-bold text-sm text-indigo-600 hover:text-indigo-800" href="{{ route('admin.messages.index') }}">
                Back to Messages
            </a>
        </div>
    </div>
@endsection
