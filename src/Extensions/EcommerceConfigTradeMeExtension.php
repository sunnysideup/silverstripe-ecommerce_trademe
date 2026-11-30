<?php

declare(strict_types=1);

namespace Sunnysideup\EcommerceTrademe\Extensions;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;

use SilverStripe\Core\Extension;
use Sunnysideup\EcommerceTrademe\Api\TradeMeGenericCmsFieldsProvider;

/**
 * EcommerceRole provides customisations to the {@link Member}
 * class specifically for this ecommerce module.
 */

class EcommerceConfigTradeMeExtension extends Extension
{
    private static $db = [
        'TradeMeIntro' => 'Varchar(255)',
    ];

    public function UpdateCMSFields(FieldList $fields)
    {
        //offline
        $fields->addFieldsToTab(
            'Root.TradeMe',
            array_merge(
                [
                    TextareaField::create('TradeMeIntro'),
                ],
                TradeMeGenericCmsFieldsProvider::get_fields()
            )
        );
    }
}
