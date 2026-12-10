@props(['status', 'backgroundColor' => '', 'textStatus' => ucfirst($status)])

<span @class([
    'px-2.5 py-1 text-xs font-medium rounded-xl',
    $backgroundColor,
])>
    {{ $textStatus }}
</span>
