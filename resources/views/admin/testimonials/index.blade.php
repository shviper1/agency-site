@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Testimonials</h1>
            <p class="text-gray-400 text-sm mt-1">Manage client feedback</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-primary-600/20 flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Add Testimonial
        </a>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-800 bg-dark-900/50">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Client</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Feedback</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach ($testimonials as $testimonial)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-dark-800 border border-gray-700 flex items-center justify-center overflow-hidden">
                                        @if($testimonial->image)
                                            <img class="h-full w-full object-cover" src="{{ asset('storage/' . $testimonial->image) }}" alt="" />
                                        @else
                                            <span class="text-xs font-bold text-gray-400">{{ substr($testimonial->name, 0, 2) }}</span>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">{{ $testimonial->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $testimonial->company }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                {{ Str::limit($testimonial->feedback, 50) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex text-yellow-400 text-xs">
                                    @for($i = 0; $i < 5; $i++)
                                        <i class="fa-solid fa-star {{ $i < $testimonial->rating ? '' : 'text-gray-700' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="text-gray-400 hover:text-primary-400 transition-colors">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-400 transition-colors">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="px-6 py-4 border-t border-gray-800">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
@endsection
