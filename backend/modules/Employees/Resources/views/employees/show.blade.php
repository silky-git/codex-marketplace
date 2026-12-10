<x-layouts.admin>
    <x-slot name="title">
        {{ $employee->contact->name }}
    </x-slot>

    <x-slot name="status">
        @if (! $employee->contact->enabled)
            <x-index.disable text="{{ trans_choice('employees::general.employees', 1) }}" />
        @endif
    </x-slot>

    <x-slot name="favorite"
        title="{{ $employee->contact->name }}"
        icon="groups"
        :route="['employees.employees.show', $employee->id]"
    ></x-slot>

    <x-slot name="buttons">
        <x-link href="{{ route('employees.employees.edit', $employee->id) }}">
            {{ trans('general.edit') }}
        </x-link>
    </x-slot>

    <x-slot name="content">
        <x-show.container>
            <x-show.summary>
                <x-show.summary.left>
                    @stack('employee_profile_start')
                        <x-slot name="avatar">
                            {{ $employee->contact->initials }}
                        </x-slot>

                        <span>{{ $employee->contact->email }}</span>
                        <span>{{ $employee->contact->phone }}</span>
                    @stack('employee_profile_end')
                </x-show.summary.left>
            </x-show.summary>

            <x-show.content>
                @stack('employee_content_start')
                    <x-show.content.left>
                        @stack('employee_birth_day_start')
                            @if ($employee->birth_day)
                                <div class="flex flex-col text-sm mb-5">
                                    <div class="font-medium">{{ trans('employees::employees.birth_day') }}</div>
                                    <span>
                                        <x-date date="{{ $employee->birth_day }}" />
                                    </span>
                                </div>
                            @endif
                        @stack('employee_birth_day_end')

                        @stack('employee_gender_start')
                            @if ($employee->gender)
                                <div class="flex flex-col text-sm mb-5">
                                    <div class="font-medium">{{ trans('employees::employees.gender') }}</div>
                                    <span>{{ $employee->gender }}</span>
                                </div>
                            @endif
                        @stack('employee_gender_end')

                        @stack('employee_department_start')
                            @if ($employee->department->name)
                                <div class="flex flex-col text-sm mb-5">
                                    <div class="font-medium">{{ trans_choice('employees::general.departments', 1) }}</div>
                                    <span>{{ $employee->department->name }}</span>
                                </div>
                            @endif
                        @stack('employee_department_end')

                        @stack('employee_address_start')
                            @if ($employee->contact->address)
                                <div class="flex flex-col text-sm mb-">
                                    <div class="font-medium">{{ trans('general.address') }}</div>
                                    <span>{{ $employee->contact->address }}<br>{{ $employee->contact->location }}</span>
                                </div>
                            @endif
                        @stack('employee_address_end')
                    </x-show.content.left>                   
                @stack('employee_content_end')

                <x-show.content.right>
                    <x-tabs active="payroll">
                        <x-slot name="navs">
                            @stack('employee_payroll_tab_start')
                                <x-tabs.nav
                                    id="payroll"
                                    name="{{ trans('employees::general.payroll') }}"
                                    active
                                    class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                />
                            @stack('employee_payroll_tab_end')
                            
                            @stack('employee_assets_tab_start')
                                <x-tabs.nav
                                    id="assets"
                                    name="{{ trans('employees::general.assets') }}"
                                    class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                />
                            @stack('employee_assets_tab_end')

                            @stack('employee_leaves_tab_start')
                                <x-tabs.nav
                                    id="leaves"
                                    name="{{ trans('employees::general.leaves') }}"
                                    class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                />
                            @stack('employee_leaves_tab_end')

                            @php($attachment = $employee->attachment ?: [])
                            @if ($attachment)
                                @stack('employee_attachment_tab_start')
                                    <x-tabs.nav
                                        id="attachment"
                                        name="{{ trans_choice('general.attachments', 2) }}"
                                        class="relative px-8 text-sm text-black text-center pb-2 cursor-pointer transition-all border-b swiper-slide"
                                    />
                                @stack('employee_attachment_tab_end')
                            @endif
                            </x-slot>
    
                            <x-slot name="content">
                                @stack('employee_payroll_tab_content_start')
                                    <x-tabs.tab id="payroll">
                                        @if ($payroll)
                                            @stack('payroll_employee_content')
                                        @else
                                            <x-show.no-records 
                                                description="{{ trans('employees::employees.suggestion.payroll') }}" 
                                                url="{{ route('apps.app.show', 'payroll') }}" 
                                                text-action="{{ trans('modules.learn_more') }}" 
                                                image="{{ asset('modules/Employees/resources/assets/img/suggestions/payroll.png') }}"
                                            />
                                        @endif
                                    </x-tabs.tab>
                                @stack('employee_payroll_tab_content_end')

                                @stack('employee_assets_tab_content_start')
                                    <x-tabs.tab id="assets">
                                        @if ($assets)
                                            @stack('assets_employee_content')
                                        @else
                                            <x-show.no-records 
                                                description="{{ trans('employees::employees.suggestion.assets') }}" 
                                                url="{{ route('apps.app.show', 'assets') }}" 
                                                text-action="{{ trans('modules.learn_more') }}" 
                                                image="{{ asset('modules/Employees/resources/assets/img/suggestions/assets.png') }}"
                                            />
                                        @endif
                                    </x-tabs.tab>
                                @stack('employee_assets_tab_content_end')

                                @stack('employee_leaves_tab_content_start')
                                    <x-tabs.tab id="leaves">
                                        @if ($leaves)
                                            @stack('leaves_employee_content')
                                        @else
                                            <x-show.no-records 
                                                description="{{ trans('employees::employees.suggestion.leaves') }}" 
                                                url="{{ route('apps.app.show', 'leaves') }}" 
                                                text-action="{{ trans('modules.learn_more') }}" 
                                                image="{{ asset('modules/Employees/resources/assets/img/suggestions/leaves.png') }}"
                                            />
                                        @endif
                                    </x-tabs.tab>
                                @stack('employee_leaves_tab_content_end')
    
                                @stack('employee_attachment_tab_content_start')
                                    <x-tabs.tab id="attachment">
                                        @foreach ($attachment as $file)
                                            <x-media.file :file="$file"></x-media.file>
                                        @endforeach
                                    </x-tabs.tab>
                                @stack('employee_attachment_tab_content_end')
                            </x-slot>
                        </x-tabs>
                </x-show.content.right>
            </x-show.content>
        </x-show.container>
    </x-slot>

    <x-script alias="employees" file="employees" />
</x-layouts.admin>
