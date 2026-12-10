     {{-- Document Details --}}
     <div class="p-3 relative">
         <h4 class="capitalize mb-5 lg:text-lg font-medium text-black">
             {{ trans('warehouse::fulfillments.columns.details') }}</h4>

         <div class="grid grid-cols-1 divide-y-2">
             <div class="py-2">
                 <ul class="list-none space-y-2">
                     <li> <a class="underline underline-offset-2 text-blue"
                             @if ($fulfillment->document_type == 'Modules\Inventory\Models\TransferOrder') href="{{ route('inventory.transfer-orders.show', $fulfillment->document->id) }}">
                       @else
                       href="{{ route('sales-purchase-orders.sales-orders.show', [
                           'sales_order' => $fulfillment->document->id,
                           'company_id' => company_id(),
                       ]) }}"> @endif
                             {{ $fulfillment->document->type . ' : ' . $fulfillment->document->document_number }}</a>
                     </li>
                     <li> {{ trans('warehouse::fulfillments.components.asgn_user') }} -
                         {{ $fulfillment->assignedUserName() }} </li>
                 </ul>
             </div>
         </div>
     </div>
     {{-- Document Details End --}}
     {{-- Notes/Comments --}}
     <div class="p-3 relative">
         <h4 class="lg:text-lg font-medium text-black capitalize mb-5">
             {{ trans_choice('warehouse::fulfillments.comment', 2) }}</h4>

         <div class="max-h-46 overflow-y-auto">
             @if (count($fulfillment->comments) > 0)
                 <ol class="relative border-l border-gray-200 dark:border-gray-700">
                     @foreach ($fulfillment->comments as $comment)
                         <li class="mb-10 ml-4">
                             <div
                                 class="absolute w-3 h-3 bg-gray-200 rounded-full mt-1.5 -left-1.5 border border-white">
                             </div>
                             <time class="mb-1 text-sm font-normal leading-none text-gray-400">
                                 {{ \Carbon\Carbon::create($comment->created_at)->format('l jS \of F Y h:i:s A') }}
                             </time>
                             <h5 class=" font-semibold text-gray-900">{{ $comment->user->name }}
                             </h5>
                             <p class="mb-4 text-sm font-normal">{{ $comment->comment }}</p>
                         </li>
                     @endforeach
                 </ol>
             @else
                 <div class="flex p-4 text-sm text-blue-700 bg-blue-100 rounded-lg dark:bg-blue-200 dark:text-blue-800 mb-8"
                     role="alert">
                     <svg aria-hidden="true" class="flex-shrink-0 inline w-5 h-5 mr-3" fill="currentColor"
                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                         <path fill-rule="evenodd"
                             d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                             clip-rule="evenodd"></path>
                     </svg>
                     <span class="sr-only">Info</span>
                     <div>
                         {{ trans('warehouse::fulfillments.alerts.no_comments') }}
                     </div>
                 </div>
             @endif
         </div>
     </div>
     {{-- Notes/Comments End --}}
     {{-- Company Details --}}
     <div class="p-3 relative">
         <h4 class="lg:text-lg font-medium text-black capitalize mb-5">
             {{ trans('warehouse::fulfillments.columns.company') }}</h4>

         <div class="grid grid-cols-1 divide-y-2">
             <div class="py-2">
                 <ul class="list-none">
                     <li>{{ company()->name }}</li>
                     <li>{{ company()->address }}</li>
                     <li>{{ company()->location }}</li>
                 </ul>
             </div>
         </div>
     </div>
     {{-- Company Details End --}}
     {{-- Customer Details --}}
     <div class="p-3 relative">
         <h4 class="lg:text-lg font-medium text-black capitalize mb-5">
             {{ trans('warehouse::fulfillments.columns.customer') }}</h4>

         <div class="grid grid-cols-1 divide-y-2">
             <div class="py-2">
                 @if (isset($fulfillment->document->contact_id))
                     <a class="underline underline-offset-2 text-blue"
                         href="{{ route('customers.show', [
                             'company_id' => company_id(),
                             'customer' => $fulfillment->document->contact_id,
                         ]) }}">{{ $fulfillment->document->contact_email ?? $fulfillment->document->contact_name }}</a>
                 @endif
             </div>
             <div class="py-2">
                 <h6 class="lg:text-lg font-medium text-black capitalize mb-3">
                     {{ trans('warehouse::fulfillments.headers.contact_info') }}</h6>
                 <ul class="list-none">
                     <li>{{ $fulfillment->document->contact_name }}</li>
                     <li>{{ $fulfillment->document->contact_phone }}</li>
                     <li>{{ $fulfillment->document->contact_email }}</li>
                 </ul>
             </div>
             <div class="py-2">
                 <h6 class="lg:text-lg font-medium text-black capitalize mb-3">
                     {{ trans('warehouse::fulfillments.columns.shipping_address') }}
                 </h6>
                 <ul class="list-none">
                     <li>{{ $fulfillment->document->contact_address }}</li>
                     <li>{{ create_joinable_string([$fulfillment->document->contact_city, $fulfillment->document->contact_state, $fulfillment->document->contact_country], ',') }}
                     </li>
                 </ul>
             </div>
         </div>
     </div>
     {{-- Customer Details End --}}
