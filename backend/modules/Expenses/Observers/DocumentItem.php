<?php

namespace Modules\Expenses\Observers;

use App\Abstracts\Observer;
use App\Models\Document\DocumentItem as Model;
use App\Traits\Jobs;
use Modules\Expenses\Jobs\CreateDocumentItemAddition;
use Modules\Expenses\Jobs\DeleteDocumentItemAddition;
use Modules\Expenses\Models\ExpenseClaim;

class DocumentItem extends Observer
{
    use Jobs;

    public function created(Model $documentItem)
    {
        if ($this->isNotValidType($documentItem->type)) {
            return;
        }

        if ($request = $this->getAdditionRequest($documentItem)) {
            $this->dispatch(new CreateDocumentItemAddition($request));
        }
    }

    public function deleted(Model $documentItem)
    {
        if ($this->isNotValidType($documentItem->type)) {
            return;
        }

        if (!$document_item_addition = $documentItem->expense_claim_addition) {
            return;
        }

        $this->dispatch(new DeleteDocumentItemAddition($document_item_addition));
    }

    private function isNotValidType(string $type): bool
    {
        return $type !== ExpenseClaim::TYPE;
    }

    private function getAdditionRequest(Model $document_item): ?array
    {
        $items = request()->input('items', []);
        foreach ($items as $item) {
            if ($item['name'] !== $document_item->name) {
                continue;
            }

            return [
                'company_id'       => $document_item->company_id,
                'document_item_id' => $document_item->id,
                'expense_date'     => $item['expense_date'],
            ];
        }

        return null;
    }
}
