<?php

namespace Modules\Pos\Http\ViewComposers;

use File;
use Image;
use App\Models\Auth\User;
use Illuminate\View\View;
use App\Models\Common\Media;
use Illuminate\Support\Facades\Log;
use Modules\Pos\Models\CashRegister;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Exception\NotReadableException;

class PrepareDataForReceipt
{
    public function compose(View $view)
    {
        $order = $view->getData()['order'];

        $served_by = User::where('id', $order->created_by)->pluck('name')->first() ?? __('pos::pos.cashier');

        $payments = $order->transactions
            ->where('type', 'income')
            ->map(function ($transaction) {
                return [
                    // TODO: keep additional transactions data instead of comparing with a setting
                    'type'   => $this->getPaymentMethod($transaction->payment_method),
                    // 'type'   => $transaction->payment_method  == "offline-payments.bank_card.pos" ? trans("pos::pos.card") : trans("pos::pos.cash"),
                    'amount' => $transaction->amount,
                    'reference' => $transaction->reference ?? '',
                    'mada_approved_ref' => $transaction->mada_approved_ref ?? '',
                ];
            });

        $remaining_amount = $order->amount - $order->paid;
        if ($remaining_amount < 0) {
            $remaining_amount = 0;
        }

        $warehouse_name = CashRegister::getCurrentShift();

        $warehouse_name = !empty($warehouse_name) ? $warehouse_name->warehouse->name : '';


        $tran_ref = $order->transactions
            ->where('type', 'income')
            ->where('payment_method', 'offline-payments.bank_transfer.2')
            ->pluck('reference')
            ->first();

        // TODO: keep additional order data instead of getting from transactions
        $change = $order->transactions
            ->where('type', 'expense')
            ->pluck('amount')
            ->first();

        $total = $order->totals
            ->where('code', 'total')
            ->pluck('amount')
            ->first();

        $view->with('served_by', $served_by)
            ->with('payments', $payments)
            ->with('change', $change)
            ->with('total', $total)
            ->with('tran_ref', $tran_ref)
            ->with('warehouse_name', $warehouse_name)
            ->with('remaining_amount', $remaining_amount)
            ->with('logo', $this->getLogo());
    }

    protected function getLogo(): string
    {
        if (!setting('pos.general.show_logo_in_receipt')) {
            return '';
        }

        $media_id = setting('company.logo');

        $media = Media::find($media_id);

        if (!empty($media)) {
            $path = $media->getDiskPath();

            if (Storage::missing($path)) {
                return '';
            }
        } else {
            $path = base_path('public/img/company.png');
        }

        try {
            $image = Image::cache(function ($image) use ($media, $path) {
                $width = setting('invoice.logo_size_width');
                $height = setting('invoice.logo_size_height');

                if ($media) {
                    $image->make(Storage::get($path))->resize($width, $height)->encode();
                } else {
                    $image->make($path)->resize($width, $height)->encode();
                }
            });
        } catch (NotReadableException | \Exception $e) {
            Log::info('Company ID: ' . company_id() . ' modules/Pos/Http/ViewComposers/PrepareDataForReceipt.php exception.');
            Log::info($e->getMessage());

            $path = base_path('public/img/company.png');

            $image = Image::cache(function ($image) use ($path) {
                $width = setting('invoice.logo_size_width');
                $height = setting('invoice.logo_size_height');

                $image->make($path)->resize($width, $height)->encode();
            });
        }

        if (empty($image)) {
            return '';
        }

        $extension = File::extension($path);

        return 'data:image/' . $extension . ';base64,' . base64_encode($image);
    }

    public function getPaymentMethod($payment_method = '')
    {
        switch ($payment_method) {
            case 'offline-payments.bank_card.pos':
                return trans('pos::pos.card');
                break;

            case 'offline-payments.bank_transfer.2':
                return trans('pos::pos.bank_transfer');
                break;

            default:
                return trans('pos::pos.cash');
                break;
        }
    }
}
