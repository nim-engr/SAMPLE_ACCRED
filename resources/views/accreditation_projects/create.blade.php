<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Accreditation Project</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('accreditation-projects.store') }}">
            @include('accreditation_projects._form')
        </form>
    </div>
</x-app-layout>