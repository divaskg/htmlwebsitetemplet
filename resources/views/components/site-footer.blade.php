<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <h2>PROMOTECH India</h2>
                <p>PROMOTECH Fabrication Machines Pvt. Ltd. is the Indian subsidiary of PROMOTECH Sp. z o.o., Białystok, Poland.</p>
            </div>
            <div>
                <h2>Products</h2>
                <ul>
                    @foreach ($navCategories as $category)
                        <li><a href="/products/{{ $category->slug }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Company</h2>
                <ul>
                    @foreach (config('navigation.main') as $item)
                        <li><a href="{{ $item['path'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Offices</h2>
                @foreach ($branches as $branch)
                    <p>
                        <strong>{{ $branch->name }}</strong><br>
                        @if ($branch->address) {{ $branch->address }}<br> @endif
                        @if ($branch->phone) <a href="tel:{{ preg_replace('/[^\d+]/', '', $branch->phone) }}">{{ $branch->phone }}</a><br> @endif
                        @if ($branch->email) <a href="mailto:{{ $branch->email }}">{{ $branch->email }}</a> @endif
                    </p>
                @endforeach
            </div>
        </div>
        <div class="footer-legal">
            <span>&copy; {{ date('Y') }} PROMOTECH India. All rights reserved.</span>
            <ul style="display:flex;gap:1.25rem;flex-wrap:wrap">
                @foreach (config('navigation.legal') as $item)
                    <li><a href="{{ $item['path'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
