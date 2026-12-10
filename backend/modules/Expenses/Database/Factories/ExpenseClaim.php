<?php

namespace Modules\Expenses\Database\Factories;

use App\Events\Document\DocumentCancelled;
use App\Events\Document\DocumentCreated;
use App\Events\Document\DocumentReceived;
use App\Events\Document\DocumentSent;
use App\Events\Document\DocumentViewed;
use App\Events\Document\PaymentReceived;
use App\Jobs\Document\UpdateDocument;
use App\Models\Common\Contact;
use App\Models\Common\Item;
use App\Models\Setting\Tax;
use App\Traits\Documents;
use App\Utilities\Overrider;
use Database\Factories\Document;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Employees\Models\Employee;
use Modules\Expenses\Models\ExpenseClaim as Model;

class ExpenseClaim extends Document
{
    use Documents;

    protected $model = Model::class;

    public function definition(): array
    {
        $contact = Contact::vendor()->enabled()->inRandomOrder()->first();
        if (!$contact) {
            $contact = Contact::factory()->vendor()->enabled()->create();
        }

        $statuses = ['draft', 'pending', 'approved', 'partial', 'paid', 'cancelled'];

        return array_merge(parent::definition(), [
            'type'               => Model::TYPE,
            'document_number'    => $this->getNextDocumentNumber('expense-claim'),
            'category_id'        => $this->company->categories()->expense()->inRandomOrder()->pluck('id')->first(),
            'contact_id'         => $contact->id,
            'contact_name'       => $contact->name,
            'contact_email'      => $contact->email,
            'contact_tax_number' => $contact->tax_number,
            'contact_phone'      => $contact->phone,
            'contact_address'    => $contact->address,
            'status'             => $this->faker->randomElement($statuses),
        ]);
    }

    /**
     * Indicate that the model status is approved.
     */
    public function approved(): Factory
    {
        return $this->state([
            'status' => 'approved',
        ]);
    }

    /**
     * Indicate that the model status is pending.
     */
    public function pending(): Factory
    {
        return $this->state([
            'status' => 'pending',
        ]);
    }

    public function items(): Factory
    {
        return parent::items()->state(function (array $attributes) {
            $items = $attributes['items'];

            foreach ($items as &$item) {
                $item['expense_date'] = $this->faker->date();
            }

            return [
                'items' => $items,
            ];
        });
    }

    /**
     * Configure the model factory.
     */
    public function configure(): Factory
    {
        return $this->afterCreating(function (Model $document) {
            Overrider::load('currencies');

            $init_status = $document->status;

            $document->status = 'draft';
            event(new DocumentCreated($document, request()));
            $document->status = $init_status;

            $amount = $this->faker->randomFloat(2, 1, 1000);

            $taxes = Tax::enabled()->get();

            if ($taxes->count()) {
                $tax = $taxes->random(1)->first();
            } else {
                $tax = Tax::factory()->enabled()->create();
            }

            $items = Item::enabled()->get();

            if ($items->count()) {
                $item = $items->random(1)->first();
            } else {
                $item = Item::factory()->enabled()->create();
            }

            $items = [
                [
                    'name'         => $item->name,
                    'description'  => $this->faker->text,
                    'item_id'      => $item->id,
                    'tax_ids'      => [$tax->id],
                    'quantity'     => '1',
                    'price'        => $amount,
                    'currency'     => $document->currency_code,
                    'expense_date' => $this->faker->date(),
                ]
            ];

            $request = [
                'items'               => $items,
                'recurring_frequency' => 'no',
                'reimburse'           => $this->faker->randomElement([0, 1]),
                'employee_contact_id' => $this->getEmployeeContactId(),
            ];

            $updated_document = $this->dispatch(new UpdateDocument($document, $request));

            switch ($init_status) {
                case 'received':
                    event(new DocumentReceived($updated_document));

                    break;
                case 'sent':
                    event(new DocumentSent($updated_document));

                    break;
                case 'viewed':
                    $updated_document->status = 'sent';
                    event(new DocumentViewed($updated_document));
                    $updated_document->status = $init_status;

                    break;
                case 'partial':
                case 'paid':
                    $payment_request = [
                        'paid_at' => $updated_document->due_at,
                        'type'    => config('type.' . $document->type . '.transaction_type'),
                    ];

                    if ($init_status === 'partial') {
                        $payment_request['amount'] = (int)round($amount / 3, $document->currency->precision);
                    }

                    event(new PaymentReceived($updated_document, $payment_request));

                    break;
                case 'cancelled':
                    event(new DocumentCancelled($updated_document));

                    break;
            }
        });
    }

    private function getEmployeeContactId()
    {
        $contact = Contact::type('employee')->enabled()->inRandomOrder()->first();
        if (!$contact) {
            $contact = Contact::factory()->enabled()->create(['type' => 'employee']);
        }

        if (!Employee::where('contact_id', $contact->id)->exists()) {
            Employee::factory()->create(['contact_id' => $contact->id]);
        }

        return $contact->id;
    }
}
