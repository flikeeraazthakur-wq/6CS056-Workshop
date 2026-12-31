@props(['course' => null])

<x-form-input name="name" label="Course name" :value="$course?->name" required maxlength="255" />
<x-form-textarea name="description" label="Description" :value="$course?->description" maxlength="1000" rows="4" />
<x-form-input name="duration" label="Duration (weeks)" type="number" :value="$course?->duration" required min="1" max="520" />
<x-form-input name="fee" label="Fee" type="number" :value="$course?->fee" required min="0" step="0.01" />

<div class="mb-5">
    <label for="difficulty" class="mb-1.5 block text-sm font-medium text-gray-700">Difficulty</label>
    <select
        id="difficulty"
        name="difficulty"
        required
        class="block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2 {{ $errors->has('difficulty') ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }}"
    >
        <option value="">Select difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}" @selected(old('difficulty', $course?->difficulty) === $difficulty)>{{ $difficulty }}</option>
        @endforeach
    </select>
    @error('difficulty')
        <div class="mt-1.5 text-sm text-red-600">{{ $message }}</div>
    @enderror
</div>

<input type="hidden" name="is_active" value="0">
<div class="mb-5 flex items-center gap-2">
    <input
        id="is_active"
        type="checkbox"
        name="is_active"
        value="1"
        class="size-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
        @checked((bool) old('is_active', $course?->is_active ?? true))
    >
    <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
</div>
@error('is_active')
    <div class="mb-5 text-sm text-red-600">{{ $message }}</div>
@enderror
