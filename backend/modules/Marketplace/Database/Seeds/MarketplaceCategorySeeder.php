<?php

namespace Modules\Marketplace\Database\Seeds;

use Illuminate\Database\Seeder;
use Modules\Marketplace\Models\MarketplaceCategory;
use Illuminate\Support\Facades\Schema;

class MarketplaceCategorySeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        // DB::table('marketplace_categories')->truncate();
        Schema::enableForeignKeyConstraints();

        $categories = [
            // ================= ROOT CATEGORIES =================

            [
                'id' => 1,
                'name' => [
                    'en-GB' => 'Grocery',
                    'ar-SA' => 'بقالة',
                    'ko-KR' => '식료품점',
                ],
                'image' => 'Pasta.png',
                'parent_id' => null,
            ],
            [
                'id' => 9,
                'name' => [
                    'en-GB' => 'Clothes',
                    'ar-SA' => 'الملابس',
                    'ko-KR' => '옷',
                ],
                'image' => 'clothes.png',
                'parent_id' => null,
            ],
            [
                'id' => 13,
                'name' => [
                    'en-GB' => 'Electronics',
                    'ar-SA' => 'إلكترونيات',
                    'ko-KR' => '전자제품',
                ],
                'image' => 'elctronics.png',
                'parent_id' => null,
            ],
            [
                'id' => 14,
                'name' => [
                    'en-GB' => 'Polymer',
                    'ar-SA' => 'بوليمر',
                    'ko-KR' => '폴리머',
                ],
                'image' => 'mobile.jpeg',
                'parent_id' => null,
            ],
            [
                'id' => 21,
                'name' => [
                    'en-GB' => 'Super Market',
                    'ar-SA' => 'سوبر ماركت',
                    'ko-KR' => '식료품점',
                ],
                'image' => 'Supermarket.png',
                'parent_id' => null,
            ],
            [
                'id' => 27,
                'name' => [
                    'en-GB' => 'Home & Kitchen',
                    'ar-SA' => 'المنزل والمطبخ',
                    'ko-KR' => '집과 부엌',
                ],
                'image' => 'homekitchen.png',
                'parent_id' => null,
            ],

            // ================= GROCERY CHILDREN =================

            [
                'id' => 2,
                'name' => [
                    'en-GB' => 'Rice & Legumes',
                    'ar-SA' => 'ارز وبقوليات',
                    'ko-KR' => '쌀과 콩류',
                ],
                'image' => 'riceandreg.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 3,
                'name' => [
                    'en-GB' => 'Pasta and Noodles',
                    'ar-SA' => 'مكرونة ونودلز',
                    'ko-KR' => '파스타와 국수',
                ],
                'image' => 'pastanodels.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 4,
                'name' => [
                    'en-GB' => 'Oil and Ghee',
                    'ar-SA' => 'زيت وسمنة',
                    'ko-KR' => '기름과 버터',
                ],
                'image' => 'oilandchee.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 5,
                'name' => [
                    'en-GB' => 'Canned Food',
                    'ar-SA' => 'معلبات',
                    'ko-KR' => '통조림 식품',
                ],
                'image' => 'cannedfood.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 6,
                'name' => [
                    'en-GB' => 'Snacks',
                    'ar-SA' => 'طعام خفيف',
                    'ko-KR' => '가벼운 음식',
                ],
                'image' => 'snack.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 7,
                'name' => [
                    'en-GB' => 'Drinks',
                    'ar-SA' => 'مشروبات',
                    'ko-KR' => '음료수',
                ],
                'image' => 'drinks.jpeg',
                'parent_id' => 1,
            ],
            [
                'id' => 8,
                'name' => [
                    'en-GB' => 'Sweets & Chocolate',
                    'ar-SA' => 'الحلوي والشوكلاته',
                    'ko-KR' => '과자와 초콜릿',
                ],
                'image' => 'sweetandchoclets.jpeg',
                'parent_id' => 1,
            ],

            // ================= ELECTRONICS CHILDREN =================

            [
                'id' => 15,
                'name' => [
                    'en-GB' => 'TV',
                    'ar-SA' => 'تلفزيونات',
                    'ko-KR' => 'TV',
                ],
                'image' => 'tv.jpeg',
                'parent_id' => 13,
            ],
            [
                'id' => 16,
                'name' => [
                    'en-GB' => 'Steel',
                    'ar-SA' => 'فولاذ',
                    'ko-KR' => '강철',
                ],
                'image' => 'laptop.jpeg',
                'parent_id' => 13,
            ],
            [
                'id' => 17,
                'name' => [
                    'en-GB' => 'Tabs',
                    'ar-SA' => 'اجهزة تابلت',
                    'ko-KR' => '정제',
                ],
                'image' => 'download.png',
                'parent_id' => 13,
            ],
            [
                'id' => 18,
                'name' => [
                    'en-GB' => 'Video Games',
                    'ar-SA' => 'العاب فديو',
                    'ko-KR' => '비디오 게임',
                ],
                'image' => 'vg.jpeg',
                'parent_id' => 13,
            ],
            [
                'id' => 19,
                'name' => [
                    'en-GB' => 'Materials',
                    'ar-SA' => 'مواد',
                    'ko-KR' => '재료',
                ],
                'image' => 'network.jpeg',
                'parent_id' => 13,
            ],
            [
                'id' => 20,
                'name' => [
                    'en-GB' => 'Plastic',
                    'ar-SA' => 'بلاستيك',
                    'ko-KR' => '플라스틱',
                ],
                'image' => 'datastroage.jpeg',
                'parent_id' => 13,
            ],
        ];

        foreach ($categories as $category) {
            MarketplaceCategory::create([
                'id' => $category['id'],
                'name' => $category['name'],
                'image' => $category['image'],
                'marketplace_category_id' => $category['parent_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
