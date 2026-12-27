@php
    $game = $currentGame ?? \App\Support\Games::current();
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route(\App\Support\Games::defaultSlug() . '.home') }}" class="brand">
                    @include('partials.icon', ['name' => 'emblem'])
                    <span>Elders</span>
                </a>
                <p>Справочники клана Elders по браузерным играм: монстры, предметы, карты, квесты и многое другое.</p>
            </div>

            @foreach(\App\Support\Games::all() as $g)
                <nav aria-label="Справочник: {{ $g['name'] }}">
                    <h2>{{ $g['name'] }}</h2>
                    <ul>
                        @foreach($g['sections'] as $section)
                            <li><a href="{{ route($section['route']) }}">{{ $section['label'] }}</a></li>
                        @endforeach
                        <li><a href="{{ $g['site_url'] }}" target="_blank" rel="noopener">Играть @include('partials.icon', ['name' => 'external'])</a></li>
                    </ul>
                </nav>
            @endforeach

            <div>
                <h2>Контакты</h2>
                <ul>
                    <li><a href="https://t.me/ovsijchuk" target="_blank" rel="noopener">Telegram: @ovsijchuk</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} Elders. Все права защищены.
        </div>
    </div>
</footer>
