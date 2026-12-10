<?php

namespace App\Http\Livewire\Report;

use App\Models\Common\Report;
use App\Models\Setting\Setting;
use App\Utilities\Reports as Utility;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Pin extends Component
{
    public $categories;

    public $pinned = false;

    public $reportId = null;

    public function render(): View
    {
        $pins = setting('favorites.report.' . user()->id, []);

        if (!empty($pins)) {
            $pins = json_decode($pins, true);

            foreach ($this->categories as $category) {
                foreach ($category['reports'] as $report) {
                    if (is_array($report)) {
                        $report = Report::find($report['id']);
                    }

                    if (!Utility::canShow($report->class)) {
                        continue;
                    }

                    $class = Utility::getClassInstance($report, false);

                    if (empty($class)) {
                        continue;
                    }

                    if (in_array($this->reportId, $pins)) {
                        $this->pinned = true;

                        break;
                    }
                }
            }
        }

        return view('livewire.report.pin');
    }

    public function changeStatus($report_id)
    {
        if ($this->pinned) {
            $this->removePin($report_id);
        } else {
            $this->addPin($report_id);
        }
    }

    public function addPin($report_id)
    {
        $pins = setting('favorites.report.' . user()->id, []);

        if (!empty($pins)) {
            $pins = json_decode($pins, true);
        }

        if (!is_array($pins)) {
            $pins = [];
        }

        if (in_array($report_id, $pins)) {
            return;
        }

        if (count($pins) >= 6) {
            return;
        }

        $pins[] = $report_id;


        $this->pinned = true;

        $setting = Setting::withOutGlobalScope('App\Scopes\Company')->where('key', 'favorites.report.' . user()->id)->first();

        if (!empty($setting)) {
            $settings = json_decode($setting->value, true);
            $settings = array_merge($settings, $pins);

            $setting->value = json_encode($settings);
            $setting->save();
        } else {
            Setting::create([
                "key" => "favorites.report." . user()->id,
                "value" => json_encode($pins),
                "company_id" => collect(user()->companies)->first()->id,
            ]);
        }


        $this->emit('addedPin');
    }

    public function removePin($report_id)
    {
        $pins = optional(Setting::withOutGlobalScope('App\Scopes\Company')->where('key', 'favorites.report.' . user()->id)->first())->value;


        if (!empty($pins)) {
            $pins = json_decode($pins, true);
        }


        if (!is_array($pins)) {
            return;
        }

        foreach ($pins as $key => $pinned_id) {
            if ($pinned_id != $report_id) {
                continue;
            }

            unset($pins[$key]);
            $this->pinned = false;

            break;
        }


        $setting = Setting::withOutGlobalScope('App\Scopes\Company')->where('key', 'favorites.report.' . user()->id)->first();

        if (!empty($setting)) {
            // $settings = json_decode($setting->value, true);
            // $settings = array_merge($settings, $pins);

            $setting->value = json_encode($pins);
            $setting->save();
        } else {
            Setting::create([
                "key" => "favorites.report." . user()->id,
                "value" => json_encode($pins),
                "company_id" => collect(user()->companies)->first()->id,
            ]);
        }



        $this->emit('removedPin');
    }
}
