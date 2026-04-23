<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Helper\Adminhtml;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Helper\Context;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollection;
use Magento\SalesRule\Model\RuleFactory;

/**
 * @Data
 */
class Data extends AbstractHelper
{
    /**
     * @var RuleCollection
     */
    private RuleCollection $ruleCollection;

    /**
     * @var RuleFactory
     */
    private RuleFactory $ruleFactory;

    /**
     * @param RuleFactory $ruleFactory
     * @param Context $context
     * @param RuleCollection $ruleCollection
     */
    public function __construct(
        RuleFactory    $ruleFactory,
        Context        $context,
        RuleCollection $ruleCollection
    )
    {
        $this->ruleFactory = $ruleFactory;
        $this->ruleCollection = $ruleCollection;
        parent::__construct($context);
    }

    /**
     *
     */
    const XML_PATH_SCHEDULER = 'banners_scheduling/';

    /**
     * @param $field
     * @param $storeId
     * @return mixed
     */
    public function getConfigValue($field, $storeId = null)
    {
        return $this->scopeConfig->getValue($field, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @param string $code
     * @param $storeId
     * @return mixed
     */
    public function getGeneralConfig(string $code, $storeId = null)
    {
        return $this->getConfigValue(self::XML_PATH_SCHEDULER . 'banners_scheduler_config/' . $code, $storeId);
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return $this->getGeneralConfig('enable');
    }

    //To Get Coupon Percentage

    /**
     * @param string $day
     * @return mixed
     */
    public function getDayCouponPercentage(string $day)
    {
        return $this->getDayConfig($day, $day . '_coupon_percentage');
    }

    /**
     * @return mixed
     */
    public function getTodaysCouponPercentage()
    {
        $day = strtolower($this->getCurrentDay());
        return $this->getDayCouponPercentage($day);
    }

    //To get Coupon Code

    /**
     * @param string $day
     * @return mixed
     */
    public function getDayCouponCode(string $day)
    {
        return $this->getDayConfig($day, $day . '_coupon_code');
    }

    /**
     * @return mixed
     */
    public function getTodaysCouponCode()
    {
        $day = strtolower($this->getCurrentDay());
        return $this->getDayCouponCode($day);
    }

    //To get today's text

    /**
     * @param string $day
     * @param string $code
     * @param $storeId
     * @return mixed
     */
    public function getDayConfig(string $day, string $code, $storeId = null)
    {
        return $this->getConfigValue(self::XML_PATH_SCHEDULER . $day . '/' . $code, $storeId);
    }

    /**
     * @param $storeId
     * @return mixed
     */
    public function getTodaysTextToDisplay($storeId = null)
    {
        $day = strtolower($this->getCurrentDay());
        return $this->getDayTextCode($day);
    }

    /**
     * @param string $day
     * @return mixed
     */
    public function getDayTextCode(string $day)
    {
        return $this->getDayConfig($day, $day . '_text');
    }

    /**
     * @return string
     */
    public function getCurrentDay(): string
    {
        return (new \DateTime())->format('l');
    }

    //Get Cart Price Rules

    /**
     * @param $couponCode
     * @return string
     * @throws \Exception
     */
    public function getPriceRules($couponCode)
    {
        $rules = $this->ruleCollection->create();
        $rules->load();

        $couponFound = false;

        foreach ($rules as $rule) {
            $code = $rule->getCode();

            if (empty($code)) {
                continue;
            }

            if (strtolower($rule->getCode()) == $couponCode) {
                $couponFound = true;

                if (!$rule->getIsActive()) {
                    $ruleFactory = $this->ruleFactory->create()->load($rule->getId());
                    $ruleFactory->setIsActive(1);
                    $ruleFactory->save();
                }

                foreach ($rules as $otherRule) {
                    $otherCode = $otherRule->getCode();
                    if (!empty($otherCode) && strtolower($otherRule->getCode()) != $couponCode && $otherRule->getIsActive()) {
                        $ruleModel = $this->ruleFactory->create()->load($otherRule->getId());
                        $ruleModel->setIsActive(0);
                        $ruleModel->save();
                    }
                }

                break;
            }
        }

        if (!$couponFound) {
            return '';
        }

        return $couponCode;
    }
}
