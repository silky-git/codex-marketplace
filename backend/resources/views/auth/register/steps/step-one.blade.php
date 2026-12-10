<div class="space-y-4" v-if="step == 1">
    <input type="hidden" name="locale" v-model="form.locale" value="en-GB"> {{-- Set to be en-GB temporary. Change to app()->locale() when the steps are translated --}}
    <x-form.group.text name="cr_name" placeholder="CR Number" label="CR Number" form-group-class=""
        input-group-class="input-group-alternative" required />
    <div>
        <date-picker element="cr_expire_date" v-model="form.cr_expire_date" :color="'#021DA5'"
        :calendar="'hijri'">
    </date-picker>
    <label for="cr_expire_date" required="required" class="text-black text-sm font-medium">
        CR Expire Date
        <span class="text-red ltr:ml-1 rtl:mr-1">*</span>
    </label>
    <input type="text"
        class="w-full text-sm px-3 py-2.5 mt-1 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-transparent focus:border-purple"
        name="cr_expire_date" id="cr_expire_date" v-model="form.cr_expire_date" placeholder="select date" />

    </div>

    <div class="border-t h-2 w-full border-black-200 "></div>
    <x-form.group.radio name="vat" label="VAT Number" :options="[
        'Exists' => 'Exists',
        'notExists' => 'Not Exists',
    ]" checked="Exists" />
    <div v-if="form.vat == 'Exists'" class="w-full">
        <x-form.group.number required name="vat_number" placeholder="VAT Number" />
    </div>
</div>
