@props(['action', 'confirmMessage' => 'Are you sure you want to delete this record?'])

<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirmMessage))" class="inline-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="button button-danger">Delete</button>
</form>
