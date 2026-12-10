@php
    $name = $name ?? 'payment_method';
@endphp
<x-form.group.select
    name="{{$name}}"
    label="{!! trans_choice('general.payment_methods', 1) !!}"
    :options="$payment_methods"
    :selected="$selected"

    form-group-class="{{ $formGroupClass }}"
    :required="$required"
    :readonly="$readonly"

    {{ $attributes }}
/>
