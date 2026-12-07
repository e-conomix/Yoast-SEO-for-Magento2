<?php
declare(strict_types=1);

namespace MaxServ\YoastSeo\Controller\Adminhtml\Render;

use Magento\Backend\App\Action\Context;
use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\App\Emulation;

class CmsBlock extends AbstractRender implements HttpGetActionInterface
{
    protected BlockRepositoryInterface $blockRepository;

    public function __construct(
        Context $context,
        FilterProvider $filterProvider,
        Emulation $emulation,
        BlockRepositoryInterface $blockRepository
    ) {
        parent::__construct($context, $filterProvider, $emulation);
        $this->blockRepository = $blockRepository;
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $blockId = (int)$this->getRequest()->getParam('cms_block_id');
        if (!$blockId) {
            return $this->jsonResult('');
        }

        try {
            $content = (string)$this->blockRepository->getById($blockId)->getContent();
        } catch (NoSuchEntityException $e) {
            // A deleted landing-page block only drops out of the analysis; nothing to log.
            return $this->jsonResult('');
        }

        return $this->jsonResult($this->renderForStore($content, $this->getStoreId()));
    }
}
