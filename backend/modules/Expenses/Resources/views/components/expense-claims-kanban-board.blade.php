<div class="flex items-center justify-center text-black mt-5 sm:mt-10 mb-10">
    <div class='w-1/2 sm:w-1/3 text-center'>
        <a class="group">
            <div class='relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2'])>
                @money($to_report, setting('default.currency'), true)
                <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
            </div>

            <span class="font-light mt-3">
                {{ trans('expenses::widgets.to_report') }}
            </span>
        </a>
    </div>
    <div class='w-1/2 sm:w-1/3 text-center'>
        <a class="group">
            <div class='relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2'])>
                @money($under_validation, setting('default.currency'), true)
                <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
            </div>

            <span class="font-light mt-3">
                {{ trans('expenses::widgets.under_validation') }}
            </span>
        </a>
    </div>
    <div class='w-1/2 sm:w-1/3 text-center'>
        <a class="group">
            <div class='relative text-xl sm:text-6xl text-purple group-hover:text-purple-700 mb-2'])>
                @money($to_be_reimbursed, setting('default.currency'), true)
                <span class="w-8 absolute left-0 right-0 m-auto -bottom-1 bg-gray-200 transition-all group-hover:bg-gray-900" style="height: 1px;"></span>
            </div>

            <span class="font-light mt-3">
                {{ trans('expenses::widgets.to_be_reimbursed') }}
            </span>
        </a>
    </div>
</div>