<x-show.accordion type="status" :open="$accordionActive == 'status'">
    <x-slot name="head">
        <x-show.accordion.head title="{{ trans('general.preperation_status') }}"
            description="{!! trans($description, [
                'user' => $document->owner->name,
                'date' => $sent_date,
            ]) !!}" />
    </x-slot>

    <x-slot name="body">
        <div class="flex flex-wrap space-x-3 rtl:space-x-reverse">
            @if (!$hideAcceptedStatus)
                @can($permissionUpdate)
                @php
                info($document->key_value_options);
                @endphp
                    @if (isset($document->key_value_options) &&
                            isset($document->key_value_options['preperation_status']) &&
                            $document->key_value_options['preperation_status'] == 'new')
                        <x-link href="{{ route($markAcceptedRoute, $document->id) }}"
                            @click="e => e.target.classList.add('disabled')">
                            {{ trans('general.preperation_status_accepted') }}
                        </x-link>
                    @endif
                @endcan
            @endif

            @if (!$hideFinalizedStatus)
                @can($permissionUpdate)
                    @if (isset($document->key_value_options) &&
                            isset($document->key_value_options['preperation_status']) &&
                            $document->key_value_options['preperation_status'] == 'accepted' && $hideMakePayment)
                        <x-link href="{{ route($markFinalizedRoute, $document->id) }}"
                            @click="e => e.target.classList.add('disabled')">
                            {{ trans('general.preperation_status_finalized') }}
                        </x-link>
                    @endif
                @endcan
            @endif

            @if (!$hideCancelledStatus)
                @can($permissionUpdate)
                        <x-link href="{{ route($markCancelledRoute, $document->id) }}"
                            @click="e => e.target.classList.add('disabled')">
                            {{ trans('general.preperation_status_cancelled') }}
                        </x-link>
                @endcan
            @endif
        </div>
    </x-slot>
</x-show.accordion>
