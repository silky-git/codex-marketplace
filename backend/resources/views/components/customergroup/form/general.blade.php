<x-form.section>
    <x-slot name="head">
        <x-form.section.head
            title=""
            description=""
        />
    </x-slot>

    <x-slot name="body">



            <x-form.group.text name="name" label="{{ trans('general.name') }}"  form-group-class="col-span-12"/>
            @if ($errors->has('name'))
                <div class="col-span-12 text-sm text-red-600">{{ $errors->first('name') }}</div>
            @endif
            <x-form.group.text name="note" label="{{ trans('general.note') }}" form-group-class="col-span-12" not-required/>

            <x-form.group.number name="discount_value" label="{{ trans('general.discount_value') }}" form-group-class="col-span-12"/>
            @if ($errors->has('discount_value'))
                <div class="col-span-12 text-sm text-red-600">{{ $errors->first('discount_value') }}</div>
            @endif

           <?php $contact=\App\Models\Common\Contact::all()?>

           <x-form.group.select name="single_id" label="mycon" :options="$contact" />




    </x-slot>
</x-form.section>
