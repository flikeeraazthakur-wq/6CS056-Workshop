@props(['course' => null])

<x-form-input name="name" label="Course name" :value="$course?->name" required maxlength="255" />
<x-form-textarea name="description" label="Description" :value="$course?->description" maxlength="1000" />
<x-form-input name="duration" label="Duration (weeks)" type="number" :value="$course?->duration" required min="1" max="520" />
<x-form-input name="fee" label="Fee" type="number" :value="$course?->fee" required min="0" step="0.01" />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty" required class="{{ $errors->has('difficulty') ? 'input-error' : '' }}">
        <option value="">Select difficulty</option>
        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}" @selected(old('difficulty', $course?->difficulty) === $difficulty)>{{ $difficulty }}</option>
        @endforeach
    </select>
    @error('difficulty')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<input type="hidden" name="is_active" value="0">
<div class="form-group checkbox-row">
    <input
        id="is_active"
        type="checkbox"
        name="is_active"
        value="1"
        @checked((bool) old('is_active', $course?->is_active ?? true))
    >
    <label for="is_active">Active</label>
</div>
@error('is_active')
    <div class="field-error">{{ $message }}</div>
@enderror
