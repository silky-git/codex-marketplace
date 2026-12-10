<div id="widget-{{ $class->model->id }}" class="lg:w-1/1 mt-10">
    <div class="pb-2 my-4 lg:my-0">
        <div class="flex justify-between font-medium mb-2">
            <h2 class="text-black" title="{{ $class->model->name }}">
                {{ $class->model->name }}
            </h2>
        </div>
        <span class="h-6 block border-b text-black-400 text-xs truncate">
            {{ $class->getDescription() }}
        </span>
    </div>

    <div class="flex mt-3">
        <div class="w-full lg:w-10/12">
            {!! $chart->container() !!}
        </div>

        <div class="w-full lg:w-2/12 mt-11">
            <div class="cash-flow-item mb-10">
                <span class="text-green cash-flow-text">{{ trans('inventory::widgets.total_stock') }}</span>

                <div class="cash-flow-result">
                    {{ $totals['item'] }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('body_scripts')
    {!! $chart->script() !!}
@endpush
