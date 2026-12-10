<x-show.accordion type="approval" :open="($accordionActive == 'approval')">
    <x-slot name="head">
        <x-show.accordion.head
            :title="trans('expenses::expense_claims.approve')"
            :description="$description"
        />
    </x-slot>

    <x-slot name="body" class="block" override="class">
        <div class="flex flex-wrap rtl:space-x-reverse">
            @if ($expense_claim->status === 'refused')
                @can('update-expenses-expense-claims')
                    <x-link
                        href="{{ route('expenses.expense-claims.pending', $expense_claim->id) }}"
                        class="px-3 py-1.5 mb-3 mr-3 rounded-md text-sm font-medium leading-6 bg-gray-100 hover:bg-gray-200 disabled:bg-gray-50"
                        override="class">
                        {{ trans('expenses::expense_claims.request_approval') }}
                    </x-link>
                @endcan
            @else
                @can('update-expenses-expense-claims')
                    @if($expense_claim->status == 'draft')
                        <x-link
                            href="{{ route('expenses.expense-claims.pending', $expense_claim->id) }}"
                            class="px-3 py-1.5 mb-3 mr-3 rounded-md text-sm font-medium leading-6 bg-gray-100 hover:bg-gray-200 disabled:bg-gray-50"
                            override="class">
                            {{ trans('expenses::expense_claims.request_approval') }}
                        </x-link>
                    @endif
                    @can('update-expenses-approve-expense-claims')
                        @if($expense_claim->status != 'approved')
                            <x-link
                                href="{{ route('expenses.expense-claims.approved', $expense_claim->id) }}"
                                class="px-3 py-1.5 mb-3 mr-3 rounded-md text-sm font-medium leading-6 bg-gray-100 hover:bg-gray-200 disabled:bg-gray-50"
                                override="class">
                                {{ trans('expenses::expense_claims.mark_approved') }}
                            </x-link>
                        @endif
                        <x-button
                            @click="onRefuse({{ $expense_claim->id }})"
                            class="px-3 py-1.5 mb-3 mr-3 rounded-md text-sm font-medium leading-6 bg-red hover:bg-red-700 text-white disabled:bg-red-100"
                            override="class"
                        >
                            {{ trans('expenses::expense_claims.refuse') }}
                        </x-button>
                    @endcan
                @endcan
            @endif
        </div>
    </x-slot>
</x-show.accordion>
