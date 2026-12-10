<x-tooltip id="{{ $id }}" placement="{{ $position }}" message="{{ $disableText }}">
    <span class="material-icons{{ $iconType }} {{$textColor}} text-sm ml-2">
        {{ $icon }}
    </span>
</x-tooltip>
