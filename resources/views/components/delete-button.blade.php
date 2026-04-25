<form action="{{ $url }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-600 hover:text-red-800 font-medium transition duration-150 ease-in-out">
        Delete
    </button>
</form>
