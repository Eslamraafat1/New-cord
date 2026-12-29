<aside class="adm-side" id="adm-side">
    <a class="adm-brand" href="{{ route('admin.home') }}">
        @if(!empty($settings['logo_image']))<img src="{{ $settings['logo_image'] }}" alt="Cord Digital">@else Cord Digital @endif
    </a>
    <nav aria-label="Dashboard sections">
        @foreach(\App\Support\AdminMenu::groups() as $title => $items)
            @if($title)<h2>{{ $title }}</h2>@endif
            <ul>
                @foreach($items as $item)
                    <li><a href="{{ $item['url'] }}" title="{{ $item['label'] }}" @if($item['hash']) data-hash="{{ $item['hash'] }}" @endif @if($item['active'] && !$item['hash']) aria-current="page" @endif>
                        <i class="fa fa-{{ $item['icon'] }}" aria-hidden="true"></i><span>{{ $item['label'] }}</span>
                    </a></li>
                @endforeach
            </ul>
        @endforeach
    </nav>
</aside>
