<?php
namespace Formularium\Form\View\Helper;

use Laminas\Form\View\Helper\AbstractHelper;
use Laminas\Form\ElementInterface;

class FormRow extends AbstractHelper
{
    public function __invoke(ElementInterface $element)
    {
        return $this->render($element);
    }

    /*
     * Change formRow's partial before rendering and reset it back to its
     * original value after rendering
     */
    public function render(ElementInterface $element)
    {
        $view = $this->getView();

        $formRow = $view->plugin('formRow');
        $formRowPartial = $formRow->getPartial();
        $formRow->setPartial('formularium/common/form-row');
        $output = $formRow->render($element);
        $formRow->setPartial($formRowPartial);

        return $output;
    }
}
