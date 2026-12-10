<div class="space-y-4" v-if="step == 2">

    <x-form.group.text name="store_name" placeholder="Store Name" label="Store Name" form-group-class="" input-group-class="input-group-alternative"
    required />
    <div class="w-full px-2 text-gray-400 text-sm">
        Store name, as it will be printed in invoices
    </div>
    @include('auth.register.phone_input')

      <x-form.group.text name="city" id="city" placeholder="City" label="City" form-group-class="" input-group-class="input-group-alternative"
      required />
      <x-form.group.text name="street" id="street" placeholder="Street" label="Street" form-group-class="" input-group-class="input-group-alternative"
      required />
      
      <!-- Add an iframe to display the Google Map -->
    <iframe name="map_iframe" id="map-iframe" width="100%" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
</div>
