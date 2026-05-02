<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Accreditation Projects</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @can('manage-accreditation-projects')
            <a href="{{ route('accreditation-projects.create') }}"
               class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
                Add Project
            </a>
        @endcan

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Project Name</th>
                    <th class="border p-2">Description</th>
                    <th class="border p-2">Period</th>
                    <th class="border p-2">Instruments</th>
                    <th class="border p-2">Supporting Documents</th>
                    @can('manage-accreditation-projects')
                        <th class="border p-2">Actions</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td class="border p-2">{{ $project->major_project_name }}</td>
                        <td class="border p-2">{{ $project->description }}</td>
                        <td class="border p-2">
                            {{ $project->date_start?->format('M d, Y') }}
                            -
                            {{ $project->date_end?->format('M d, Y') }}
                        </td>
                        <td class="border p-2">
                            @if($project->instruments_link)
                                <a href="{{ $project->instruments_link }}" target="_blank" class="text-blue-600">
                                    Open
                                </a>
                            @endif
                        </td>
                        <td class="border p-2">
                            @if($project->supporting_documents_link)
                                <a href="{{ $project->supporting_documents_link }}" target="_blank" class="text-blue-600">
                                    Open
                                </a>
                            @endif
                        </td>

                        @can('manage-accreditation-projects')
                            <td class="border p-2">
                                <a href="{{ route('accreditation-projects.edit', $project) }}"
                                   class="text-blue-600">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('accreditation-projects.destroy', $project) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete this project?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 ml-2">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border p-4 text-center">No projects found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $projects->links() }}
        </div>
    </div>
</x-app-layout>