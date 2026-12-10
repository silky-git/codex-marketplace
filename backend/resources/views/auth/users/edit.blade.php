<x-layouts.admin>
    <x-slot name="title">{{ trans('general.title.edit', ['type' => trans_choice('general.users', 1)]) }}</x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="user" method="PATCH" :route="[$route, $user->id]" :model="$user">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.group.switch name="enabled" label="{{ trans('general.enabled') }}" />

                        <x-form.section.head title="{{ trans('auth.personal_information') }}"
                            description="{{ trans('auth.form_description.personal') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <div
                            class="sm:col-span-3 grid gap-x-8 gap-y-6 {{ user()->id == $user->id ? 'grid-rows-3' : 'grid-rows-2' }}">
                            <x-form.group.text name="name" label="{{ trans('general.name') }}" />

                            <x-form.group.text name="username" label="{{ trans('general.username') }}"
                                :disabled="auth()->user()->username !== null" />

                            <x-form.group.email name="email" label="{{ trans('general.email') }}" ::disabled="{{ $user->hasPendingInvitation() ? 'true' : 'false' }}" />

                            @if (user()->id == $user->id)
                                <x-form.group.checkbox name="change_password" :options="['1' => trans('auth.change_password')]"
                                    form-group-class="sm:col-span-3" @input="onChangePassword($event)" />

                                <x-form.group.password name="password" :label="trans('auth.password.new')" v-show="show_password" />
                            @endif
                        </div>

                        <div
                            class="sm:col-span-3 grid gap-x-8 gap-y-6 {{ user()->id == $user->id ? 'grid-rows-3' : 'grid-rows-2' }}">
                            @if (setting('default.use_gravatar', '0') == '1')
                                <x-form.group.text name="fake_picture"
                                    label="{{ trans_choice('general.pictures', 1) }}" disabled
                                    placeholder="{{ trans('settings.default.use_gravatar') }}"
                                    form-group-class="sm:col-span-3 sm:row-span-2" />
                            @else
                                <x-form.group.file name="picture" label="{{ trans_choice('general.pictures', 1) }}"
                                    not-required form-group-class="sm:col-span-3 sm:row-span-2" />
                            @endif

                            @if (user()->id == $user->id)
                                <x-form.group.password name="current_password" :label="trans('auth.password.current')"
                                    v-show="show_password" />

                                <x-form.group.password name="password_confirmation" :label="trans('auth.password.new_confirm')"
                                    v-show="show_password" />
                            @endif
                        </div>
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    @php
                        $roles_url = route('roles.index');
                    @endphp
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.assign') }}"
                            description="{!! trans('auth.form_description.assign', ['url' => $roles_url]) !!}" />
                    </x-slot>

                    <x-slot name="body">
                        @can('read-common-companies')
                            <x-form.group.select multiple remote name="companies"
                                label="{{ trans_choice('general.companies', 2) }}" :options="$companies"
                                selected-key="company_ids" :remote_action="route('companies.index')" form-group-class="sm:col-span-6" />
                        @endcan

                        @role('admin|manager')
                            @can('read-inventory-warehouses')
                                <x-form.group.select multiple remote name="warehouses"
                                    label="{{ trans_choice('inventory::general.warehouses', 2) }}" :options="$warehouses"
                                    selected-key="warehouse_ids" remote_action="{{ route('inventory.warehouses.selection') }}"
                                    form-group-class="sm:col-span-6" />
                            @endcan
                        @endrole

                        @role('admin|manager')
                        @if (user()->id !== $user->id)
                            <x-form.group.select 
                                name="roles" 
                                label="{{ __('general.roles') }}" 
                                :options="$roles" 
                                selected-key="roles.id" 
                            />
                        @endif
                    @endrole
                    
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.allowed_devices') }}" description="" />
                    </x-slot>

                    <x-slot name="body">
                        <div class="sm:col-span-6">
                            @include('auth.users.allowed_devices')
                        </div>
                    </x-slot>

                </x-form.section>

                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.preferences') }}"
                            description="{!! trans('auth.form_description.preferences') !!}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.select name="landing_page" label="{{ trans('auth.landing_page') }}"
                            :options="$landing_pages" />

                        <x-form.group.locale />
                    </x-slot>
                </x-form.section>

                @canany(['update-auth-users', 'update-auth-profile'])
                    <x-form.section>
                        <x-slot name="foot">
                            @if (user()->can('read-auth-users'))
                                <x-form.buttons cancel-route="users.index" />
                            @else
                                <x-form.buttons cancel-route="dashboard" />
                            @endif
                        </x-slot>
                    </x-form.section>
                @endcanany
            </x-form>
        </x-form.container>
    </x-slot>
    @push('scripts_start')
        <script type="text/javascript">
            var currentUserDevices = {!! json_encode($current_user_devices) !!};
        </script>
    @endpush
    <x-script folder="auth" file="users" />
</x-layouts.admin>
