<div wire:click.stop id="menu-neww" class="relative">

    @if ($keyword)
        <button type="button" class="absolute ltr:right-2 rtl:left-2 top-2 clear" wire:click="resetKeyword">
            <span class="material-icons text-sm">close</span>
        </button>
    @endif

    {!! menu('neww') !!}
</div>
