@stack('button_group_start')
    <x-dropdown id="dropdown-more-actions">
        <x-slot name="trigger">
            <span class="material-icons">more_horiz</span>
        </x-slot>
        @stack('button_dropdown_start')


        @stack('button_print_start')
                <x-dropdown.link href="{{  route('vendor-statement.print', $vendor->id) }}" target="_blank">
                    {{ trans('general.print') }}
                </x-dropdown.link>
        @stack('button_print_end')

        @stack('button_pdf_start')
            <x-dropdown.link href="{{  route('vendor-statement.pdf', $vendor->id)  }}">
                {{ trans('general.download_pdf') }}
            </x-dropdown.link>
        @stack('button_pdf_end')

        @stack('button_pdf_start')
            <x-dropdown.link href="{{  route('vendor-statement.email', $vendor->id)  }}">
                {{ trans('vendor-statement::general.send_email') }}
            </x-dropdown.link>
        @stack('button_pdf_end')


        @stack('button_dropdown_end')
    </x-dropdown>
@stack('button_group_end')
