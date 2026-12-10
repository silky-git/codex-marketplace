<?php

namespace Modules\Marketplace\Database\Seeds;

use App\Models\City;
use App\Models\Country;
use App\Abstracts\Model;
use Illuminate\Database\Seeder;

class CountiesAndCitiesSeeder extends Seeder
{
    private $country;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->createCountries();
        $this->createCities();

        Model::reguard();
    }

    /**
     * Run the countries seeds.
     *
     * @return void
     */

    public function createCountries()
    {
        $this->country = Country::create([
            'name'=>['en-GB' => 'Saudi Arabia', 'ar-SA' => 'المملكة العربية السعودية'],'short_name'=>'SA','status' => 1
        ]);
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function createCities()
    {
        $cities = [
            ['name'=>['en-GB' => 'Riyadh', 'ar-SA' => 'الرياض'], 'latitude' => '24.774265', 'longitude' => '46.738586', 'status' => '1'],
            ['name'=>['en-GB' => 'Makkah Al Mukarramah', 'ar-SA' => 'مكة المكرمة'], 'latitude' => '21.41483931', 'longitude' => '39.81930154', 'status' => '1'],
            ['name'=>['en-GB' => 'Jeddah', 'ar-SA' => 'جدة'], 'latitude' => '21.4858', 'longitude' => '39.1925', 'status' => '1'],
            ['name'=>['en-GB' => 'khamis Mushait', 'ar-SA' => 'خميس مشيط'], 'latitude' => '18.31113241', 'longitude' => '42.76485816', 'status' => '1'],
            ['name'=>['en-GB' => 'Hafar Al Batin', 'ar-SA' => 'حفر الباطن'], 'latitude' => '28.35031669', 'longitude' => '45.96542349', 'status' => '1'],
            ['name'=>['en-GB' => 'Hafar Al Batin', 'ar-SA' => 'حفر الباطن'], 'latitude' => '28.35031669', 'longitude' => '45.96542349', 'status' => '1'],
            ['name'=>['en-GB' => 'Unayzah', 'ar-SA' => 'عنيزة'], 'latitude' => '26.08668787', 'longitude' => '43.98856020', 'status' => '1'],
            ['name'=>['en-GB' => 'Dammam', 'ar-SA' => 'الدمام'], 'latitude' => '26.41155034', 'longitude' => '50.09096152', 'status' => '1'],
            ['name'=>['en-GB' => 'Taif', 'ar-SA' => 'الطائف'], 'latitude' => '21.26844211', 'longitude' => '40.43306312', 'status' => '1'],
            ['name'=>['en-GB' => 'Arar', 'ar-SA' => 'عرعر'], 'latitude' => '30.983334', 'longitude' => '41.016666', 'status' => '1'],
            ['name'=>['en-GB' => 'Yanbu', 'ar-SA' => 'ينبع'], 'latitude' => '24.03643129', 'longitude' => '38.19671608', 'status' => '1'],
            ['name'=>['en-GB' =>'Hafar Al Batin', 'ar-SA' => 'حفر الباطن'], 'latitude' => '28.35031669', 'longitude' => '45.96542349', 'status' => '1'],
            ['name'=>['en-GB' =>'Al Duwadimi', 'ar-SA' => 'الدوادمي'], 'latitude' => '24.507143', 'longitude' => '44.408798', 'status' => '1'],
            ['name'=>['en-GB' => 'Abu Arish', 'ar-SA' => 'ابو عريش'], 'latitude' => '16.9692', 'longitude' => '42.8443', 'status' => '1'],
            ['name'=>['en-GB' => 'Sabya', 'ar-SA' => 'صبيا'], 'latitude' => '17.1548', 'longitude' => '42.6269', 'status' => '1'],
            ['name'=>['en-GB' => 'Najran', 'ar-SA' => 'نجران'], 'latitude' => '17.5656', 'longitude' => '44.2289', 'status' => '1'],
            ['name'=>['en-GB' => 'Sharurah', 'ar-SA' => 'شرورة'], 'latitude' => '17.4850', 'longitude' => '47.1167', 'status' => '1'],
            ['name'=>['en-GB' => 'Hawtat Bani Tamim', 'ar-SA' => 'حوطة بني تميم'], 'latitude' => '23.5252', 'longitude' => '46.8447', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Hariq', 'ar-SA' => 'الحريق'], 'latitude' => '23.6245', 'longitude' => '46.5114', 'status' => '1'],
            ['name'=>['en-GB' => 'Ash Shimasiyah', 'ar-SA' => 'الشماسية'], 'latitude' => '26.3189', 'longitude' => '44.2574', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Bukayriyah', 'ar-SA' => 'البكيرية'], 'latitude' => '26.1616', 'longitude' => '43.6567', 'status' => '1'],
            ['name'=>['en-GB' => 'Ras Tannurah', 'ar-SA' => 'رأس تنورة'], 'latitude' => '26.7730', 'longitude' => '49.9982', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Badai', 'ar-SA' => 'البدائع'], 'latitude' => '25.9812', 'longitude' => '43.7334', 'status' => '1'],
            ['name'=>['en-GB' => 'Riyad Al Khabra', 'ar-SA' => 'رياض الخبراء'], 'latitude' => '26.0533', 'longitude' => '43.5415', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Khafji', 'ar-SA' => 'الخفجي'], 'latitude' => '28.4257', 'longitude' => '48.4887', 'status' => '1'],
            ['name'=>['en-GB' => 'Yanbu', 'ar-SA' => 'ينبع'], 'latitude' => '24.03643129', 'longitude' => '38.19671608', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Duwadimi', 'ar-SA' => 'الدوادمي'], 'latitude' => '24.507143', 'longitude' => '44.408798', 'status' => '1'],
            ['name'=>['en-GB' => 'Ushaiqer', 'ar-SA' => 'أشيقر'], 'latitude' => '25.34030262', 'longitude' => '45.18127441', 'status' => '1'],
            ['name'=>['en-GB' => 'Shaqra', 'ar-SA' => 'شقراء'], 'latitude' => '25.2476', 'longitude' => '45.2525', 'status' => '1'],
            ['name'=>['en-GB' => 'Dhahran', 'ar-SA' => 'الظهران'], 'latitude' => '26.21610216', 'longitude' => '50.03170353', 'status' => '1'],
            ['name'=>['en-GB' => 'Wadi ad-Dawasir', 'ar-SA' => 'وادي الدواسر'], 'latitude' => '20.47713913', 'longitude' => '44.88763065', 'status' => '1'],
            ['name'=>['en-GB' => 'Hail', 'ar-SA' => 'حائل'], 'latitude' => '27.49094549', 'longitude' => '41.72631858', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Quwaiiyah', 'ar-SA' => 'القويعية'], 'latitude' => '24.046389', 'longitude' => '45.265556', 'status' => '1'],
            ['name'=>['en-GB' => 'Tabuk', 'ar-SA' => 'تبوك'], 'latitude' => '28.3835', 'longitude' => '36.5662', 'status' => '1'],
            ['name'=>['en-GB' => 'At Taif', 'ar-SA' => 'الطائف'], 'latitude' => '21.26076337', 'longitude' => '40.43306312', 'status' => '1'],
            ['name'=>['en-GB' => 'Buraydah', 'ar-SA' => 'بريدة'], 'latitude' => '26.3592', 'longitude' => '43.9818', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Hufuf', 'ar-SA' => 'الهفوف'], 'latitude' => '25.3800', 'longitude' => '49.5888', 'status' => '1'],
            ['name'=>['en-GB' => 'Ad Dammam', 'ar-SA' => 'الدمام'], 'latitude' => '26.41401021', 'longitude' => '50.09782797', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Madinah Al Munawwarah', 'ar-SA' => 'المدينة المنورة'], 'latitude' => '24.5247', 'longitude' => '39.5692', 'status' => '1'],
            ['name'=>['en-GB' => 'Abha', 'ar-SA' => 'ابها'], 'latitude' => '18.2465', 'longitude' => '42.5117', 'status' => '1'],
            ['name'=>['en-GB' => 'Jazan', 'ar-SA' => 'جازان'], 'latitude' => '16.8894', 'longitude' => '42.5706', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Majmaah', 'ar-SA' => 'المجمعة'], 'latitude' => '25.8967', 'longitude' => '45.3557', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Khubar', 'ar-SA' => 'الخبر'], 'latitude' => '26.2172', 'longitude' => '50.1971', 'status' => '1'],
            ['name'=>['en-GB' => 'Ahad Rifaydah', 'ar-SA' => 'احد رفيده'], 'latitude' => '18.14696296', 'longitude' => '42.82782050', 'status' => '1'],
            ['name'=>['en-GB' => 'Al Qatif', 'ar-SA' => 'القطيف'], 'latitude' => '26.565191', 'longitude' => '49.996376', 'status' => '1'],
            ['name'=>['en-GB' => 'Qaryat Al Ulya', 'ar-SA' => 'قرية العليا'], 'latitude' => '27.5548', 'longitude' => '47.6948', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Jubail', 'ar-SA' => 'الجبيل'], 'latitude' => '26.9598', 'longitude' => '49.5687', 'status' => '1'],
            ['name' => ['en-GB' => 'An Nuayriyah', 'ar-SA' => 'النعيرية'], 'latitude' => '27.4704', 'longitude' => '48.4855', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Wajh', 'ar-SA' => 'الوجه'], 'latitude' => '26.2366', 'longitude' => '36.4689', 'status' => '1'],
            ['name' => ['en-GB' => 'Buqayq', 'ar-SA' => 'بقيق'], 'latitude' => '25.9168', 'longitude' => '49.6707', 'status' => '1'],
            ['name' => ['en-GB' => 'Az Zulfi', 'ar-SA' => 'الزلفي'], 'latitude' => '26.3099', 'longitude' => '44.8318', 'status' => '1'],
            ['name' => ['en-GB' => 'Khaybar', 'ar-SA' => 'خيبر'], 'latitude' => '25.6858', 'longitude' => '39.2921', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Ghat', 'ar-SA' => 'الغاط'], 'latitude' => '26.0302', 'longitude' => '44.9471', 'status' => '1'],
            ['name' => ['en-GB' => 'Umluj', 'ar-SA' => 'املج'], 'latitude' => '25.0500', 'longitude' => '37.2651', 'status' => '1'],
            ['name' => ['en-GB' => 'Rabigh', 'ar-SA' => 'رابغ'], 'latitude' => '22.7907', 'longitude' => '39.0190', 'status' => '1'],
            ['name' => ['en-GB' => 'Afif', 'ar-SA' => 'عفيف'], 'latitude' => '23.9052', 'longitude' => '42.9125', 'status' => '1'],
            ['name' => ['en-GB' => 'Thadiq', 'ar-SA' => 'ثادق'], 'latitude' => '25.2794', 'longitude' => '45.8707', 'status' => '1'],
            ['name' => ['en-GB' => 'Sayhat', 'ar-SA' => 'سيهات'], 'latitude' => '26.48166680', 'longitude' => '50.03253259', 'status' => '1'],
            ['name' => ['en-GB' => 'Tarut', 'ar-SA' => 'تاروت'], 'latitude' => '26.5642', 'longitude' => '50.0496', 'status' => '1'],
            ['name' => ['en-GB' => 'Ad Diriyah', 'ar-SA' => 'الدرعية'], 'latitude' => '24.7514', 'longitude' => '46.5355', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Muzahimiyah', 'ar-SA' => 'المزاحمية'], 'latitude' => '24.464924', 'longitude' => '46.273952', 'status' => '1'],
            ['name' => ['en-GB' => 'Badr', 'ar-SA' => 'بدر'], 'latitude' => '23.7730', 'longitude' => '38.7963', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Kharj', 'ar-SA' => 'الخرج'], 'latitude' => '24.14678913', 'longitude' => '47.32018674', 'status' => '1'],
            ['name' => ['en-GB' => 'Ad Dilam', 'ar-SA' => 'الدلم'], 'latitude' => '23.9766', 'longitude' => '47.1557', 'status' => '1'],
            ['name' => ['en-GB' => 'Ash Shinan', 'ar-SA' => 'الشنان'], 'latitude' => '27.1781', 'longitude' => '42.4430', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Khurmah', 'ar-SA' => 'الخرمة'], 'latitude' => '21.9246', 'longitude' => '42.0287', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Jumum', 'ar-SA' => 'الجموم'], 'latitude' => '21.61430889', 'longitude' => '39.70271367', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Majardah', 'ar-SA' => 'المجاردة'], 'latitude' => '19.1284', 'longitude' => '41.9246', 'status' => '1'],
            ['name' => ['en-GB' => 'As Sulayyil', 'ar-SA' => 'السليل'], 'latitude' => '20.4669', 'longitude' => '45.5629', 'status' => '1'],
            ['name' => ['en-GB' => 'Tathilith', 'ar-SA' => 'تثليث'], 'latitude' => '19.5342', 'longitude' => '43.5030', 'status' => '1'],
            ['name' => ['en-GB' => 'Bishah', 'ar-SA' => 'بيشة'], 'latitude' => '19.9764', 'longitude' => '42.5902', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Baha', 'ar-SA' => 'الباحة'], 'latitude' => '20.0217', 'longitude' => '41.4713', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Qunfidhah', 'ar-SA' => 'القنفذة'], 'latitude' => '19.1281', 'longitude' => '41.0787', 'status' => '1'],
            ['name' => ['en-GB' => 'Muhayil', 'ar-SA' => 'محايل'], 'latitude' => '18.5474', 'longitude' => '42.0534', 'status' => '1'],
            ['name' => ['en-GB' => 'Thuwal', 'ar-SA' => 'ثول'], 'latitude' => '22.3023', 'longitude' => '39.1231', 'status' => '1'],
            ['name' => ['en-GB' => 'Duba', 'ar-SA' => 'ضبا'], 'latitude' => '27.3457', 'longitude' => '35.7243', 'status' => '1'],
            ['name' => ['en-GB' => 'Turbah', 'ar-SA' => 'تربه'], 'latitude' => '21.2076', 'longitude' => '41.6211', 'status' => '1'],
            ['name' => ['en-GB' => 'Safwa', 'ar-SA' => 'صفوى'], 'latitude' => '26.6275', 'longitude' => '49.9162', 'status' => '1'],
            ['name' => ['en-GB' => 'Inak', 'ar-SA' => 'عنك'], 'latitude' => '26.5143', 'longitude' => '50.0034', 'status' => '1'],
            ['name' => ['en-GB' => 'Turaif', 'ar-SA' => 'طريف'], 'latitude' => '31.6661', 'longitude' => '38.6635', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Qurayyat', 'ar-SA' => 'القريات'], 'latitude' => '31.3296', 'longitude' => '37.3614', 'status' => '1'],
            ['name' => ['en-GB' => 'Sakaka', 'ar-SA' => 'سكاكا'], 'latitude' => '29.8780', 'longitude' => '40.1043', 'status' => '1'],
            ['name' => ['en-GB' => 'Rafha', 'ar-SA' => 'رفحاء'], 'latitude' => '29.6273', 'longitude' => '43.5193', 'status' => '1'],
            ['name' => ['en-GB' => 'Dawmat Al Jandal', 'ar-SA' => 'دومة الجندل'], 'latitude' => '29.8108', 'longitude' => '39.8888', 'status' => '1'],
            ['name' => ['en-GB' => 'Ar Rass', 'ar-SA' => 'الرس'], 'latitude' => '25.8517', 'longitude' => '43.5222', 'status' => '1'],
            ['name' => ['en-GB' => 'Al Midhnab', 'ar-SA' => 'المذنب'], 'latitude' => '25.8569', 'longitude' => '44.2242', 'status' => '1'],

        ];

        foreach ($cities as $city) {
            $cityModel = new City();
            $cityModel->name = $city['name'];
            $cityModel->latitude = $city['latitude'];
            $cityModel->longitude = $city['longitude'];
            $cityModel->status = $city['status'];
            $cityModel->country_id = $this->country->id;
            $cityModel->save();
        }
    }
}
