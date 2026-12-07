<?php
/**
 * Most Viewed Module
 *
 * @category    QaisarSatti
 * @package     QaisarSatti_MostViewed
 * @author      Muhammad Qaisar Satti
 * @Email       qaisarssatti@gmail.com
 *
 */
namespace QaisarSatti\MostViewed\Helper;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const MOSTVIEWED_MODULE_ENABLED = 'qaisarsatti_mostviewed/general/enabled';
    const MOSTVIEWED_HOME_TITLE     = 'qaisarsatti_mostviewed/general/home_title';
    const MOSTVIEWED_HOME_SHOW      = 'qaisarsatti_mostviewed/general/home_product_show';


    public function __construct(
        \Magento\Framework\App\Helper\Context $context
    ) {
        parent::__construct($context);
    }
    public function getEnabled()
    {
        return $this->scopeConfig->getValue(
            self::MOSTVIEWED_MODULE_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getHomeTitle()
    {
        return$this->scopeConfig->getValue(
            self::MOSTVIEWED_HOME_TITLE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
    public function getNoProductShown()
    {
        return $this->scopeConfig->getValue(
            self::MOSTVIEWED_HOME_SHOW,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    
}
