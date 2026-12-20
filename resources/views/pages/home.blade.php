<x-layouts.app
    title="PROMOTECH India | Bevelling, welding and drilling machines"
    description="PROMOTECH India supplies plate and pipe bevelling machines, welding automation, cutting automation, drilling machines and hydraulic punchers.">
    {{-- Interim home page. Replace the markup with the approved promotech-site/index.html sections once that folder is available. --}}
    <section class="section">
        <div class="wrap">
            <h1>PROMOTECH India</h1>
            <p>Machines for plate and pipe preparation, welding, cutting and drilling.</p>
        </div>
    </section>
    <section class="section section--plate" aria-labelledby="cats-heading">
        <div class="wrap">
            <h2 id="cats-heading">Product categories</h2>
            <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(240px,1fr))">
                @foreach ($categories as $category)
                    <a class="cat-tile" href="/products/{{ $category->slug }}">
                        <span class="cat-tile__name">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
