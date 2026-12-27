{{-- Params: $categories, $activeId (int|null), $allActive (bool) --}}
<aside class="panel side-nav">
    <nav aria-label="Категории квестов">
        <h2>Категории</h2>
        <ul>
            <li>
                <a href="{{ route('skazanie.quests') }}" @if($allActive ?? false) aria-current="page" @endif>
                    Все квесты
                    <span class="count">{{ $categories->sum('quests_count') }}</span>
                </a>
            </li>
            @foreach($categories as $category)
                <li>
                    <a href="{{ route('skazanie.quest.category', ['slug' => $category->slug]) }}" @if(($activeId ?? null) === $category->id) aria-current="page" @endif>
                        {{ $category->name }}
                        <span class="count">{{ $category->quests_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>
