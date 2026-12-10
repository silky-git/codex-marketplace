<x-layouts.admin>
    <x-slot name="title">
        {{ trans('general.title.edit', ['type' => trans_choice('general.roles', 2)]) }}
    </x-slot>

    <x-slot name="favorite" title="{{ trans('general.title.edit', ['type' => trans_choice('general.roles', 2)]) }}"
        icon="warehouses" route="roles.create"></x-slot>

    <x-slot name="content">
        <x-form.container>
            <x-form id="role" :route="['roles.update', $role->id]" :model="$role" method="PATCH">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('general.general') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="display_name" label="{{ trans('general.name') }}"  />

                        <x-form.group.lang-text name="name" label="{{ trans('general.code') }}" :value="$role->getTranslations('name')" />

                        <x-form.group.lang-textarea name="description" label="{{ trans('general.description') }}" :value="$role->getTranslations('description')"
                            not-required />
                    </x-slot>
                </x-form.section>

                <section class="w-full space-y-3 p-4 bg-gray-50">
                    <!-- Title -->
                    <h3 class="text-lg  font-bold">{{ trans_choice('general.permissions', 2) }}</h3>

                    <!-- Select Buttons -->
                    <div class="flex justify-start gap-3">
                        <button
                            @click="permissionSelectAll"
                            type="button"
                            class="inline-flex justify-center text-base font-medium py-1 px-2 border border-schemePrimary-blue rounded text-schemePrimary-blue hover:text-white bg-white hover:bg-schemePrimary-blue capitalize">
                            {{ trans('general.select_all') }}
                        </button>
                        <button
                            @click="permissionUnselectAll"
                            type="button"
                            class="inline-flex justify-center text-base font-medium py-1 px-2 border border-schemePrimary-blue rounded text-schemePrimary-blue hover:text-white bg-white hover:bg-schemePrimary-blue capitalize">
                            {{ trans('general.unselect_all') }}
                        </button>
                    </div>

                    <!-- CRUD buttons -->
                    {{-- <div class="grid grid-cols-4 gap-4">
                        @foreach ($actions as $action)
                            <button @click="setTab('{{ $action }}')" type="button"
                                class="inline-flex justify-center py-3 border rounded-lg font-semibold shadow capitalize"
                                :class="[tab == '{{ $action }}' ?
                                    'text-white bg-primary' :
                                    'text-primary hover:text-white bg-white hover:bg-primary'
                                ]">
                                {{ ucwords($action) }}
                            </button>
                        @endforeach
                    </div> --}}

                    <!-- Content -->
                    <div class="rounded shadow-lg bg-white h-full p-6 space-y-8 w-full">
                        <p v-if="this.form.errors.has('permissions')" v-text="this.form.errors.get('permissions')" class=" text-red-500"></p>
                        {{-- @foreach ($permissions as $action => $action_permissions)
                        <div v-show="tab == '{{ $action }}'" >
                            <div class="flex justify-start gap-3">
                                <button
                                    @click="select('{{ $action }}')"
                                    type="button"
                                    class="inline-flex font-medium justify-center py-1 px-2 rounded text-white shadow-lg hover:text-primary bg-primary hover:bg-white capitalize">
                                    {{ trans('general.select_all') }}
                                </button>
                                <button
                                    @click="unselect('{{ $action }}')"
                                    type="button"
                                    class="inline-flex font-medium justify-center py-1 px-2 rounded text-white shadow-lg hover:text-primary bg-primary hover:bg-white capitalize">
                                    {{ trans('general.unselect_all') }}
                                </button>
                            </div>
                            <ul class="list-none text-primary grid sm:grid-cols-2 lg:grid-cols-3 mt-3">
                                <!-- Select Buttons -->
                               @foreach($action_permissions as $item)
                               <li class="flex justify-start">
                                   <div class="flex items-center gap-3">
                                       @if (($item->name == 'read-admin-panel'))
                                       {{ Form::checkbox('permissions', $item->id, null, ['id' => 'permissions-' . $item->id,
                                       'class' => ['w-4', 'h-4', 'text-primary', 'bg-gray-100', 'rounded-lg', 'border', 'border-gray-100', 'text-xs'], 'v-model' => 'form.permissions', ':disabled' => 'form.permissions.includes(permissions.read_client_portal)']) }}
                                       @elseif (($item->name == 'read-client-portal'))
                                           {{ Form::checkbox('permissions', $item->id, null, ['id' => 'permissions-' . $item->id,
                                           'class' => ['w-4', 'h-4', 'text-primary', 'bg-gray-100', 'rounded-lg', 'border', 'border-gray-100', 'text-xs'], 'v-model' => 'form.permissions', ':disabled' => 'form.permissions.includes(permissions.read_admin_panel)']) }}
                                       @else
                                           {{ Form::checkbox('permissions', $item->id, null, ['id' => 'permissions-' . $item->id,
                                           'class' => ['w-4', 'h-4', 'text-primary', 'bg-gray-100', 'rounded-lg', 'border', 'border-gray-100', 'text-xs'], 'v-model' => 'form.permissions']) }}
                                       @endif
                                       <label for="permissions-{{ $item->id }}" class="font-medium text-base capitalize">
                                           {{ $item->title }}
                                       </label>
                                   </div>
                               </li>
                               @if (($item->name == 'read-admin-panel') || ($item->name == 'read-client-portal'))
                                   {{ Form::hidden($item->name, $item->id, ['id' => $item->name]) }}
                               @endif
                            @endforeach
                           </ul>
                        </div>
                        @endforeach --}}
                        @include('auth.roles.edit_permission',['premessions'=>$permissions])
                    </div>
                    <x-form.section>
                        <x-slot name="foot">
                            <x-form.buttons cancel-route="roles.index" />
                        </x-slot>
                    </x-form.section>
                    </section>

                @stack('create_roles_start')
            </x-form>
        </x-form.container>
    </x-slot>
    @include('auth.roles.scripts')
    <x-script folder="auth" file="roles" />
</x-layouts.admin>
