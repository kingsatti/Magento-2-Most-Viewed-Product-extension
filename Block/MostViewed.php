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
    protected $helper;
    protected $_reviewFactory;
    protected $_imageBuilder;
    protected $productStatus;
    protected $productVisibility;
    private $mostViewed;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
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



    /**
     * Visible, enabled products of this store, most viewed first.
     * Needs Stores > Configuration > General > Reports > Enable Reports = Yes.
     */
    public function getBestSellerData()
    {
        if ($this->mostViewed !== null) {
            return $this->mostViewed;
        }
        $currentStoreId = $this->_storeManager->getStore()->getId();
        // addViewsCount() sorts by views, most first.
        $ids = array_map('intval', $this->_productsFactory->create()
            ->addViewsCount()
            ->setStoreId($currentStoreId)
            ->addStoreFilter($currentStoreId)
            ->getColumnValues('entity_id'));
        if (empty($ids)) {
            return $this->mostViewed = [];
        }
        $collection = $this->_productsFactory->create()
            ->addAttributeToSelect('*')
            ->addAttributeToFilter('entity_id', ['in' => $ids])
            ->addAttributeToFilter('status', ['in' => $this->productStatus->getVisibleStatusIds()])
            ->addStoreFilter($currentStoreId)
            ->setVisibility($this->productVisibility->getVisibleInSiteIds());
        // Keep the views ranking; $ids are integers.
        $collection->getSelect()->order(new \Magento\Framework\DB\Sql\Expression('FIELD(e.entity_id, ' . implode(',', $ids) . ')'));
        return $this->mostViewed = $collection->setPageSize(max(1, (int) $this->helper->getNoProductShown()))->setCurPage(1);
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