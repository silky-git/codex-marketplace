<?php

namespace Modules\Shopify\Traits;

use PHPShopify\ShopifySDK;

trait Remote
{
    protected function getRemote()
    {
        $shopify_type = setting('shopify.type');

        if ($shopify_type == 'private') {
            $config = [
                'ShopUrl' => setting('shopify.url'),
                'ApiKey' => setting('shopify.api_key'),
                'Password' => setting('shopify.api_password'),
            ];
        } else if ($shopify_type == 'public'){
            $config = [
                'ShopUrl' => setting('shopify.url'),
                'AccessToken' => setting('shopify.access_token'),
            ];
        }

        return new ShopifySDK($config);
    }

    /**
     * Fetching all data without limit
     * 
     * @return Array
     */
    public function fetchUnlimitedData($type, $optional = [])
    {
        try {
            $shopify = $this->getRemote();

            $stil_have = 'yes';

            $last_id = 0;

            $data = [];

            do {
                $response = $shopify->$type->get(array_merge(['limit' => '250', 'since_id' => $last_id], $optional));

                if (empty($response)) {
                    $stil_have = 'no';
                } else {
                    $last_id = end($response)['id'];

                    foreach ($response as $data_part) {
                        array_push($data, $data_part);
                    }
                }
            } while ($stil_have === 'yes');

        } catch (\Exception $e) {
            setting()->set('shopify.sync', 0);
            setting()->save();

            return $e->getMessage();
        }

        return $data;
    }
}
