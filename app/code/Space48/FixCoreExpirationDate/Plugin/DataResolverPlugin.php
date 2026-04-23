<?php
/**
 * Space48_FixCoreExpirationDate
 *
 * @category    Space48
 * @package     Space48_FixCoreExpirationDate
 * @Date        04/2017
 * @license     http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @author      @diazwatson
 */

namespace Space48\FixCoreExpirationDate\Plugin;

use Magento\SalesRule\Model\Rule as RuleModel;

class DataResolverPlugin
{

    /**
     * @param RuleModel $subject
     * @return void
     */
    public function beforeGetToDate(RuleModel $subject)
    {
        $campaignId = $subject->getData('campaign_id');

        if (is_null($campaignId)) {
            $subject->setData('to_date', null);
        }
    }

}