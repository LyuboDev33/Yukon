<form action="{{ url()->current() }}" method="GET" class="product-search-bar">

    @foreach(request()->except(['search', 'page']) as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach

    <input
        type="search"
        name="search"
        value="{{ request('search') }}"
        placeholder="Търсене на продукти..."
        aria-label="Търсене на продукти"
    >

    <button type="submit" aria-label="Търси">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</form>
