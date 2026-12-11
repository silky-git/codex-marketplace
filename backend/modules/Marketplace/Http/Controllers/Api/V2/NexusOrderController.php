<?php

namespace Modules\Marketplace\Http\Controllers\Api\V2;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use JsonException;
use stdClass;

class NexusOrderController
{
    public function index(Request $request, $company_id)
    {
        $user = $request->user('api');
        abort_unless($user && $user->companies()->whereKey($company_id)->exists(), 403);
        $orders = DB::table('nexus_network_orders')->where('company_id', $company_id)
            ->orderByDesc('updated_at')->orderBy('order_id')->paginate(25);
        return (new JsonResponse(['data' => $orders->items(), 'meta' => [
            'total' => $orders->total(), 'per_page' => $orders->perPage(),
        ]]))->header('Cache-Control','private, no-store');
    }

    private function sortedJsonValue($value)
    {
        if (is_array($value)) {
            return array_map([$this, 'sortedJsonValue'], $value);
        }
        if ($value instanceof stdClass) {
            $fields = get_object_vars($value);
            ksort($fields, SORT_STRING);
            return (object) array_map([$this, 'sortedJsonValue'], $fields);
        }
        return $value;
    }

    public function receive(Request $request, $company)
    {
        $mapping = config('nexus.inboxes', [])[$company] ?? [];
        $secret = $mapping['secret'] ?? '';
        $raw = $request->getContent();
        $stamp = (string) $request->header('X-Nexus-Time');
        abort_unless(is_string($secret) && strlen($secret) >= 32 && !empty($mapping['org_id']), 403);
        abort_if(strlen($raw) > 65536, 413);
        abort_unless(preg_match('/^\d{10}$/D', $stamp) && abs(time() - (int) $stamp) <= 300, 401);
        abort_unless(hash_equals(hash_hmac('sha256', $stamp . '.' . $raw, $secret), (string) $request->header('X-Nexus-Signature')), 401);
        try {
            $event = json_decode($raw, false, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            abort(422);
        }
        abort_unless($event instanceof stdClass && ($event->org_id ?? null) === $mapping['org_id'], 403);
        $seq = $event->seq ?? null;
        $digest = $event->digest ?? '';
        abort_unless(is_int($seq) && $seq > 0 && is_string($digest) && preg_match('/^[a-f0-9]{64}$/D', $digest), 422);
        unset($event->seq, $event->digest);
        $canonical = json_encode($this->sortedJsonValue($event), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_LINE_TERMINATORS | JSON_THROW_ON_ERROR);
        abort_unless(hash_equals(hash('sha256', $canonical), $digest), 409);
        $p = $event->payload ?? null;
        $type = $event->type ?? '';
        abort_unless($p instanceof stdClass && is_string($p->order_id ?? null) && strlen($p->order_id) <= 100 && $p->order_id !== '' && is_int($p->qty ?? null) && $p->qty > 0, 422);
        abort_unless(in_array($type,['order.awarded','order.dispatched','order.received','order.short_closed'],true), 422);

        DB::transaction(function () use ($company, $seq, $digest, $p, $type) {
            $key = ['company_id' => $company, 'sequence' => $seq];
            $inserted = DB::table('nexus_inbox_events')->insertOrIgnore($key + ['digest' => $digest]);
            if (!$inserted) {
                $saved = DB::table('nexus_inbox_events')->where($key)->lockForUpdate()->value('digest');
                abort_unless($saved === $digest, 409);
                return;
            }
            $orderKey = ['company_id' => $company, 'order_id' => $p->order_id];
            $orders = DB::table('nexus_network_orders')->where($orderKey);
            if ($type === 'order.awarded') {
                $ref = $p->ref ?? $p->rfq_id ?? null;
                foreach ([[$ref,100],[$p->sku ?? null,100],[$p->unit ?? null,32]] as [$field,$limit]) {
                    abort_unless(is_string($field) && $field !== '' && strlen($field) <= $limit, 422);
                }
                abort_unless(is_int($p->price ?? null) && $p->price >= 0, 422);
                $created = DB::table('nexus_network_orders')->insertOrIgnore($orderKey + [
                    'rfq_ref' => $ref, 'sku' => $p->sku, 'unit' => $p->unit,
                    'quantity' => $p->qty, 'price_halalas' => $p->price,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                abort_unless($created === 1, 409);
                return;
            }
            $order = $orders->lockForUpdate()->first();
            abort_unless($order, 409);
            $field = ['order.dispatched'=>'dispatched','order.received'=>'received','order.short_closed'=>'released'][$type];
            $available = $field === 'received' ? $order->dispatched - $order->received : $order->quantity - $order->dispatched - $order->released;
            abort_if($p->qty > $available, 409);
            $orders->increment($field, $p->qty, ['updated_at' => now()]);
        }, 3);
        return new JsonResponse(['accepted'=>true, 'digest'=>$digest]);
    }
}
