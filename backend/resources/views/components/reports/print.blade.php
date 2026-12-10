<x-layouts.print>
    <x-slot name="title">
        {{ $class->model->name }}
    </x-slot>

    <x-slot name="content">
        <h2 class="text-center">{{ $class->model->name }}</h2>
        
        @if (isset($class->display_report_date_in_print) && $class->display_report_date_in_print == true)
            <h3 class="text-center">
                @lang('general.from')
                {{ isset($class->report_start_date)? \Carbon\Carbon::parse($class->report_start_date)->format('d-m-Y'): \Carbon\Carbon::now()->startOfYear()->format('d-m-Y') }}
                @lang('general.to')
                {{ isset($class->report_end_date) ? \Carbon\Carbon::parse($class->report_end_date)->format('d-m-Y') : \Carbon\Carbon::now()->format('d-m-Y') }}
            </h3>
        @endif

        <div class="text-center">
            {{ setting('company.name') }}
        </div>

        <div class="flex items-center p-20">
            @include($class->views[$class->type])
        </div>
    </x-slot>
</x-layouts.print>
