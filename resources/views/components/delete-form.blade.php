@props(['action'])

<form action="{{ $action }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 cursor-pointer">
        Delete
    </button>
</form>
