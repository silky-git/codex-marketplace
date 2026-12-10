<?php

return [
    "description" => "Enable the standard payment option of PayTabs. <a href='https://merchant.paytabs.sa/merchant/login' target='_blank' style='color:#021da5'><b>Sign up</b></a> for a PayTabs account, and get your API credentials.",
    "enabled"     => "Enabled",
    "form" => [
        "profile_id" => [
            "label" => "Merchant profile id",
            "description"       => "Your merchant profile id , you can find the profile id on your PayTabs Merchant’s Dashboard- profile."
        ],
        "server_key" => [
            "label"       => "Server Key",
            "description" => "You can find the Server key on your PayTabs Merchant’s Dashboard - Developers - Key management",
        ],
        "currency" => [
            "label"       => "Currency",
            "description" => "The currency of the transaction.",
        ],
    ],
];
