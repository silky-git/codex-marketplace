<div id="app">
    <div class="flex flex-col lg:flex-row">
        <div override="class" class="w-full">
            <div class="relative mt-4">
                <div class="mb-14">
                    <div class="grid my-3.5 gap-y-6 gap-x-8 sm:grid-cols-6">
                        <div class="sm:col-span-6">
                            <div class="flex flex-col lg:flex-row items-start gap-x-4">
                                <div class="flex flex-col">
                                    @lang('general.permission_title_description')
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-6 overflow-x-scroll large-overflow-unset">
                            <div class="sm:col-span-6 scroll-div-mobile space-y-6">
                                @foreach ($availablePermissions as $category => $permission)
                                    <div class="sm:col-span-6  w-full">
                                        <div x-data="{ roles: null }" class="sm:col-span-6 border-0 ">
                                            <div x-on:click="roles !== {{ $loop->index }} ? roles = {{ $loop->index }} : roles = null"
                                                class="relative border-b py-3 text-left font-medium cursor-pointer">
                                                <div class="flex items-center justify-between">
                                                    <div class="lg:w-4/12 text-black-700 font-medium text-center">
                                                        {{ trans('general.'.$category) }}
                                                    </div>
                                                    <div x-bind:style="roles === {{ $loop->index }} ?
                                                        'visibility:visible !important; width:13%;' : 'width:13%;'"
                                                        class="text-black-400 text-sm text-center font-medium transition-all invisible"
                                                        style="visibility:visible !important; width:13%;">
                                                        @lang('general.full_access')
                                                    </div>
                                                    <div x-bind:style="roles === {{ $loop->index }} ?
                                                        'visibility:visible !important; width:13%;' : 'width:13%;'"
                                                        class="text-black-400 text-sm text-center font-medium transition-all invisible"
                                                        style="visibility:visible !important; width:13%;">
                                                        @lang('general.view')
                                                    </div>
                                                    <div x-bind:style="roles === {{ $loop->index }} ?
                                                        'visibility:visible !important; width:13%;' : 'width:13%;'"
                                                        class="text-black-400 text-sm text-center font-medium transition-all invisible"
                                                        style="visibility:visible !important; width:13%;">
                                                        @lang('general.create')
                                                    </div>
                                                    <div x-bind:style="roles === {{ $loop->index }} ?
                                                        'visibility:visible !important; width:13%;' : 'width:13%;'"
                                                        class="text-black-400 text-sm text-center font-medium transition-all invisible"
                                                        style="visibility:visible !important; width:13%;">
                                                        @lang('general.edit')
                                                    </div>
                                                    <div x-bind:style="roles === {{ $loop->index }} ?
                                                        'visibility:visible !important; width:13%;' : 'width:13%;'"
                                                        class="text-black-400 text-sm text-center font-medium transition-all invisible"
                                                        style="visibility:visible !important; width:13%;">
                                                        @lang('general.delete')
                                                    </div>
                                                </div> <span
                                                    x-bind:class="roles === {{ $loop->index }} ? 'rotate-180' : ''"
                                                    class="material-icons absolute right-0 bottom-3 transition-all transform rotate-180">expand_more</span>
                                            </div>

                                            <div x-ref="container{{ $loop->index }}"
                                                x-bind:style="roles == {{ $loop->index }} ? 'max-height: ' + $refs
                                                    .container{{ $loop->index }}.scrollHeight + 'px' : ''"
                                                class="relative overflow-hidden transition-all max-h-0 duration-700"
                                                style="max-height: 336px">
                                                @foreach ($permission as $key => $values)
                                                    <div id="section-{{ $loop->index }}-{{ $key }}"
                                                        class="h-14 flex items-center justify-between">
                                                        <div
                                                            class="lg:w-4/12 h-full flex items-center justify-start font-medium text-sm px-2 border-b">
                                                            {{ trans('general.'.$key) }}
                                                        </div>
                                                        <div class="h-full flex items-center justify-center bg-purple-lighter text-black-400 text-sm font-medium"
                                                            style="width: 13%;">
                                                            <input type="checkbox" name="full_access" @change="fullAccess($event,'{{ json_encode($values) }}')"
                                                                id="permissions-{{ $loop->index }}-{{ $key }}"
                                                                required="required"
                                                                class="rounded-sm text-purple border-gray-300 cursor-pointer disabled:bg-gray-200 focus:outline-none focus:ring-transparent">
                                                            <label
                                                                for="permissions-{{ $loop->index }}-{{ $key }}"
                                                                class="ml-2"></label>
                                                        </div>
                                                        @foreach ($actions as $action)
                                                            @if (in_array($action, $values))
                                                                <div class="h-full flex items-center justify-center text-black-400 text-sm font-medium border-b"
                                                                    style="width: 13%;">
                                                                    {{ Form::checkbox('permissions', array_search($action, $values), null, [
                                                                        'id' => 'permissions-' . array_search($action, $values),
                                                                        'class' => [
                                                                            'rounded-sm',
                                                                            'text-purple',
                                                                            'border-gray-300',
                                                                            'cursor-pointer',
                                                                            'disabled:bg-gray-200',
                                                                            'focus:outline-none',
                                                                            'focus:ring-transparent',
                                                                        ],
                                                                        'v-model' => 'form.permissions',
                                                                    ]) }}
                                                                </div>
                                                            @else
                                                                <div class="h-full flex items-center justify-center text-black-400 text-sm font-medium border-b"
                                                                    style="width: 13%;">
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                        <input type="hidden" name="read-{{ $key }}"
                                                            id="read-{{ $key }}" value="1"
                                                            placeholder="Enter " required="required">
                                                    </div>
                                                    <input type="hidden" name="sections" id="sections"
                                                        value="1-{{ $key }}" placeholder="Enter "
                                                        required="required">
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="notifications">
        <span mode="out-in"></span>
    </div>
    <form id="form-dynamic-component" method="POST" action="{{ url('/') }}"></form>
</div>
