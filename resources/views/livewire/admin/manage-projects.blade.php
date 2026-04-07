<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Add New Project</h3>

        @if (session()->has('message'))
            <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit="saveProject" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Project Title</label>
                <input type="text" wire:model="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea wire:model="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black sm:text-sm"></textarea>
                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">GitHub URL</label>
                    <input type="url" wire:model="github_link" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Live URL</label>
                    <input type="url" wire:model="live_link" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-black focus:ring-black sm:text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Project Image</label>
                <input type="file" wire:model="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-black hover:file:bg-gray-100">
            </div>

            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                Save Project
            </button>
        </form>
    </div>

    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-800">Your Projects</h3>
        
        @forelse($projects as $project)
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <h4 class="font-medium text-gray-900">{{ $project->title }}</h4>
                    <p class="text-xs text-gray-500 truncate w-48">{{ $project->description }}</p>
                </div>
                <div class="text-sm space-x-2">
                    <a href="{{ $project->github_link }}" target="_blank" class="text-gray-400 hover:text-black">GitHub</a>
                </div>
            </div>
        @empty
            <div class="text-sm text-gray-500 italic p-4 bg-gray-50 rounded border border-dashed border-gray-200 text-center">
                No projects added yet. Add your first one!
            </div>
        @endforelse
    </div>
</div>