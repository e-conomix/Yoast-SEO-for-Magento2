<?php
declare(strict_types=1);

namespace MaxServ\YoastSeo\Controller\Adminhtml\Render;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\App\Area;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\ResultFactory;
use Magento\Store\Model\App\Emulation;

/**
 * Renders CMS content for the Yoast analysis inside the admin. The storefront variant failed whenever the
 * storefront sits behind basic auth, requires a customer login, or runs on another domain than the admin.
 */
abstract class AbstractRender extends Action
{
    public const ADMIN_RESOURCE = 'MaxServ_YoastSeo::admin';

    protected FilterProvider $filterProvider;

    protected Emulation $emulation;

    public function __construct(
        Context $context,
        FilterProvider $filterProvider,
        Emulation $emulation
    ) {
        parent::__construct($context);
        $this->filterProvider = $filterProvider;
        $this->emulation = $emulation;
    }

    /**
     * Runs the content through the CMS block filter as the given store view's storefront would.
     */
    protected function renderForStore(string $content, int $storeId): string
    {
        $this->emulation->startEnvironmentEmulation($storeId, Area::AREA_FRONTEND, true);
        try {
            return (string)$this->filterProvider->getBlockFilter()
                ->setStoreId($storeId)
                ->filter($content);
        } finally {
            $this->emulation->stopEnvironmentEmulation();
        }
    }

    protected function getStoreId(): int
    {
        return (int)$this->getRequest()->getParam('store', 0);
    }

    protected function jsonResult(string $html): Json
    {
        /** @var Json $result */
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);

        return $result->setData(['html' => $html]);
    }
}
