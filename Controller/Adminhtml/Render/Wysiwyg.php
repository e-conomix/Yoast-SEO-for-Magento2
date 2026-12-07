<?php
declare(strict_types=1);

namespace MaxServ\YoastSeo\Controller\Adminhtml\Render;

use Magento\Framework\App\Action\HttpPostActionInterface;

class Wysiwyg extends AbstractRender implements HttpPostActionInterface
{
    /**
     * @inheritDoc
     */
    public function execute()
    {
        $content = $this->getRequest()->getPost('content');
        if (!is_string($content) || $content === '') {
            return $this->jsonResult('');
        }

        return $this->jsonResult($this->renderForStore($content, $this->getStoreId()));
    }
}
