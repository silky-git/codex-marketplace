@if(isset($link) && !empty($link))
    <a href="{{ $link }}">
        <span class="px-2.5 py-1 text-xs font-medium rounded-xl {{ $backgroundColor }} {{ $textColor }}">
            {{ $textStatus }}
        </span>
    </a>
@else
    <span class="px-2.5 py-1 text-xs font-medium rounded-xl {{ $backgroundColor }} {{ $textColor }}">
        {{ $textStatus }}
    </span>
@endif
