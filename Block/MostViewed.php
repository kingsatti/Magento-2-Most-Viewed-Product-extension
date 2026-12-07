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

namespace QaisarSatti\MostViewed\Block;

class MostViewed extends \Magento\Framework\View\Element\Template
{
    protected $_coreRegistry = null;
    protected $_collectionFactory;
    protected $_productsFactory;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        \Magento\Framework\Registry $registry,
        \QaisarSatti\MostViewed\Helper\Data $helper,
        \Magento\Reports\Model\ResourceModel\Product\CollectionFactory $productsFactory,
        \Magento\Catalog\Model\Product\Visibility $productVisibility,
        \Magento\Catalog\Model\Product\Attribute\Source\Status
        $productStatus,
        \Magento\Catalog\Block\Product\ImageBuilder $_imageBuilder,
        \Magento\Review\Model\ReviewFactory $_reviewFactory,
        array $data = []
    ) {

        $this->helper = $helper;
        $this->_coreRegistry = $registry;
        $this->_reviewFactory=$_reviewFactory;
        $this->_imageBuilder=$_imageBuilder;
        $this->productStatus = $productStatus;
        $this->productVisibility = $productVisibility;

        $this->_productsFactory = $productsFactory;
        parent::__construct($context, $data);
    }



    public function getBestSellerData(){

        $page=($this->getRequest()->getParam('p'))? $this->getRequest()->getParam('p') : 1;

        $pageSize=$this->helper->getNoProductShown();
        $currentStoreId = $this->_storeManager->getStore()->getId();

        $collection = $this->_productsFactory->create()
            ->addAttributeToSelect(
                '*'
            )->addViewsCount()->setStoreId(
                $currentStoreId
            )->addStoreFilter(
                $currentStoreId
            );
        $mostViewed = $collection->getColumnValues('entity_id');
        if (empty($mostViewed)) {
            return $mostViewed;
        }
        $newCollection = $this->_productsFactory->create()->addAttributeToSelect('*')->addFieldToFilter('entity_id',array('in',$mostViewed));
        $newCollection->addAttributeToFilter('status', ['in' => $this->productStatus->getVisibleStatusIds()]);
        $newCollection->setVisibility($this->productVisibility->getVisibleInSiteIds())->setPageSize($pageSize)->setCurPage($page);
        return $newCollection;
    }
    public function getRatingSummary($product)
    {
        $this->_reviewFactory->create()->getEntitySummary(
            $product,
            $this->_storeManager->getStore()->getId()
        );
        $ratingSummary = ($product->getRatingSummary()->getRatingSummary()) ?
            $product->getRatingSummary()->getRatingSummary() : 0 ;
        return $ratingSummary;
    }

    public function getImage($product, $imageId, $attributes = [])
    {
        return $this->_imageBuilder->setProduct($product)
            ->setImageId($imageId)
            ->setAttributes($attributes)
            ->create();
    }
    public function getTitle()
    {
        return $this->helper->getHomeTitle();
    }


}