<?php

namespace Sunnysideup\EcommerceTrademe\Extensions;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\DataExtension
  * NEW: SilverStripe\Core\Extension ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\DataExtension - subclass SilverStripe\Core\Extension instead. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Core\Extension;
use Sunnysideup\EcommerceTrademe\Api\TradeMeGenericCmsFieldsProvider;

/**
 * EcommerceRole provides customisations to the {@link Member}
 * class specifically for this ecommerce module.
 */

/**
 * ### @@@@ START REPLACEMENT @@@@ ###
 * WHY: automated upgrade
 * OLD:  extends DataExtension (ignore case)
 * NEW:  extends DataExtension (COMPLEX)
 * EXP: Check for use of $this->anyVar and replace with $this->anyVar[$this->getOwner()->ID] or consider turning the class into a trait
 * ### @@@@ STOP REPLACEMENT @@@@ ###.
 */
class EcommerceConfigTradeMeExtension extends DataExtension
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
