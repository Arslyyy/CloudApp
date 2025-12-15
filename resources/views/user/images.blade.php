<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Storage
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($images->count() === 0)
                <div class="bg-white p-6 rounded shadow text-gray-600">
                    No images uploaded yet.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($images as $image)
                        <div class="bg-white rounded shadow p-4">

                            {{-- IMAGE PREVIEW --}}
                            @if($image->visibility === 'public')
                                <img
                                    src="{{ env('SUPABASE_URL') }}/storage/v1/object/public/{{ $image->image_path }}"
                                    class="img-fluid"
                                    alt="Public Image"
                                >
                            @else
                                <div class="w-full h-48 flex items-center justify-center bg-gray-200 rounded mb-3">
                                    <span class="text-gray-500 text-sm">Private Image</span>
                                </div>
                            @endif

                            {{-- INFO --}}
                            <div class="text-sm text-gray-700 space-y-1">
                                <p><strong>Visibility:</strong>
                                    <span class="{{ $image->visibility === 'public' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ ucfirst($image->visibility) }}
                                    </span>
                                </p>
                                <p><strong>Size:</strong> {{ number_format($image->file_size / 1024, 2) }} KB</p>
                                <p><strong>Uploaded:</strong> {{ $image->created_at->format('d M Y') }}</p>
                            </div>

                            {{-- ACTION --}}
                            @if($image->visibility === 'private')
                                <div class="mt-3">
                                    <a href="{{ route('image.private', $image->id) }}" target="_blank"
                                       class="inline-block bg-indigo-600 text-white px-3 py-1 rounded text-sm">
                                        View Private
                                    </a>
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
