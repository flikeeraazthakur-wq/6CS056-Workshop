@props(['action', 'confirmMessage' => 'Are you sure you want to delete this record?'])

<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirmMessage))" class="inline-flex">
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
    >Delete</button>
</form>
