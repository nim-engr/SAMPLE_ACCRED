@csrf

<div>
    <label>Major Accreditation Project Name</label>
    <input type="text" name="major_project_name"
           value="{{ old('major_project_name', $accreditationProject->major_project_name ?? '') }}"
           class="block w-full border-gray-300 rounded-md">
    @error('major_project_name') <p class="text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label>Description</label>
    <textarea name="description" class="block w-full border-gray-300 rounded-md">{{ old('description', $accreditationProject->description ?? '') }}</textarea>
    @error('description') <p class="text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid grid-cols-2 gap-4">
    <div>
        <label>Date Start</label>
        <input type="date" name="date_start"
               value="{{ old('date_start', isset($accreditationProject) && $accreditationProject->date_start ? $accreditationProject->date_start->format('Y-m-d') : '') }}"
               class="block w-full border-gray-300 rounded-md">
    </div>

    <div>
        <label>Date End</label>
        <input type="date" name="date_end"
               value="{{ old('date_end', isset($accreditationProject) && $accreditationProject->date_end ? $accreditationProject->date_end->format('Y-m-d') : '') }}"
               class="block w-full border-gray-300 rounded-md">
    </div>
</div>

<div class="mt-4">
    <label>Link of Instruments</label>
    <input type="url" name="instruments_link"
           value="{{ old('instruments_link', $accreditationProject->instruments_link ?? '') }}"
           class="block w-full border-gray-300 rounded-md">
</div>

<div class="mt-4">
    <label>Link to Supporting Documents</label>
    <input type="url" name="supporting_documents_link"
           value="{{ old('supporting_documents_link', $accreditationProject->supporting_documents_link ?? '') }}"
           class="block w-full border-gray-300 rounded-md">
</div>

<div class="mt-6">
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">
        Save
    </button>

    <a href="{{ route('accreditation-projects.index') }}" class="ml-2 text-gray-600">
        Cancel
    </a>
</div>