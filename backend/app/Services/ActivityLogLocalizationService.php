<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

class ActivityLogLocalizationService
{
    public function getLocalizedEventName(string $eventName): array
    {
        return [
            'en-GB' => Lang::get('activity_logs.event_names.' . $eventName, [], 'en-GB'),
            'ar-SA' => Lang::get('activity_logs.event_names.' . $eventName, [], 'ar-SA'),
        ];
    }

    public function getLocalizedType(string $type): array
    {
        return [
            'en-GB' => Lang::get('activity_logs.types.' . $type, [], 'en-GB'),
            'ar-SA' => Lang::get('activity_logs.types.' . $type, [], 'ar-SA'),
        ];
    }

    public function getLocalizedDescription(string $eventName, string $identifier, string $type): string
    {
        $localizedEventName = $this->getLocalizedEventName($eventName);
        $localizedType = $this->getLocalizedType($type);

        $descriptions = [
            'en-GB' => "{$localizedType['en-GB']} {$identifier} has been {$localizedEventName['en-GB']}",
            'ar-SA' => "{$localizedType['ar-SA']} {$identifier} تم {$localizedEventName['ar-SA']}",
        ];

        return json_encode($descriptions);
    }

    public function getLocalizedString(string $jsonString): string
    {
        $descriptions = json_decode($jsonString, true);
        return $descriptions[App::getLocale()] ?? $descriptions['en-GB'];
    }
}
