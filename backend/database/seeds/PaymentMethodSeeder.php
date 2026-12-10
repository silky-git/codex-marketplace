<?php

namespace Database\Seeds;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $methods = [
           [
                'code' => 'hyperpay',
                'name' => [
                    'en-GB' => 'Hyperpay',
                    'ar-SA' => 'هايبر باي',
                ],
                'enabled' => true,
                'description' => [
                    'en-GB' => 'Pay securely using credit or debit card',
                    'ar-SA' => 'ادفع بأمان باستخدام بطاقة الائتمان أو الخصم',
                ],
                'note' => null
            ],
            [
                'code' => 'bank_transfer',
                'name' => [
                    'en-GB' => 'Bank Transfer',
                    'ar-SA' => 'تحويل بنكي',
                ],
                'enabled' => true,
                'description' => [
                    'en-GB' => 'Transfer directly to our bank account',
                    'ar-SA' => 'قم بالتحويل مباشرة إلى حسابنا المصرفي',
                ],
                'note' => null
            ],
            [
                'code' => 'cash_on_delivery',
                'name' => [
                    'en-GB' => 'Cash on Delivery',
                    'ar-SA' => 'الدفع عند الاستلام',
                ],
                'enabled' => true,
                'description' => [
                    'en-GB' => 'Pay with cash when you receive your order',
                    'ar-SA' => 'الدفع عند استلام طلبك',
                ],
                'note' => [
                    'en-GB' => 'You have selected cash on Delivery. Please have the exact amount ready when the delivery arrives.',
                    'ar-SA' => 'لقد اخترت الدفع عند الاستلام. يرجى تجهيز المبلغ المطلوب عند وصول التوصيل.',
                ]
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']], // UNIQUE KEY
                [
                    'name'    => $method['name'],
                    'enabled' => $method['enabled'],
                    'description' => $method['description'],
                    'note' => $method['note'],
                ]
            );
        }
    }
}
