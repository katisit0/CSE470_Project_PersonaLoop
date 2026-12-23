@props(['action', 'name'])

<form action="{{ $action }}" method="POST" onsubmit="return confirm('Delete ' + this.dataset.name + '?')" data-name="{{ $name }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-danger">Delete</button>
</form>
