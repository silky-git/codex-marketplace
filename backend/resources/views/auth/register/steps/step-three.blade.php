<div class="space-y-4" v-if="step == 3">
    <x-form.group.text name="username" label="User Name" placeholder="User Name" form-group-class="" input-group-class="input-group-alternative"
    required />
    <x-form.group.text name="first_name" label="First Name" placeholder="First Name" form-group-class="" input-group-class="input-group-alternative"
    required />
    <x-form.group.text name="last_name" label="Last Name" placeholder="Last Name" form-group-class="" input-group-class="input-group-alternative"
    required />
    <x-form.group.email name="email" placeholder="{{ trans('general.email') }}" form-group-class=""
    label="{{ trans('general.email') }}"
        input-group-class="input-group-alternative" />


    <x-form.group.password name="password" label="{{ trans('auth.password.pass') }}" placeholder="{{ trans('auth.password.pass') }}" form-group-class=""
        input-group-class="input-group-alternative" />

    <x-form.group.password name="password_confirmation" placeholder="{{ trans('auth.password.pass_confirm') }}"
    label="{{ trans('auth.password.pass_confirm') }}"
        form-group-class="" input-group-class="input-group-alternative" />
</div>
