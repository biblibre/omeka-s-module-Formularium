<?php

namespace Formularium\FormComponentType;

use Formularium\FormComponent\FormComponent;
use Laminas\Form\Fieldset;
use Laminas\Form\Form;
use Laminas\View\Renderer\PhpRenderer;

class FriendlyCaptcha extends AbstractFormComponentType
{
    public function getLabel(): string
    {
        return 'Friendly Captcha (antispam)'; // @translate
    }

    public function settingsFieldsetAddElements(Fieldset $fieldset): void
    {
        $fieldset->add([
            'name' => 'label',
            'type' => 'Laminas\Form\Element\Text',
            'options' => [
                'label' => 'Label', // @translate
            ],
        ]);

        $fieldset->add([
            'name' => 'sitekey',
            'type' => 'Laminas\Form\Element\Text',
            'options' => [
                'label' => 'Site key', // @translate
            ],
        ]);

        $fieldset->add([
            'name' => 'apikey',
            'type' => 'Laminas\Form\Element\Text',
            'options' => [
                'label' => 'API Key', // @translate
            ],
        ]);
    }

    public function render(PhpRenderer $renderer, Form $form, FormComponent $formComponent, $data = null): string
    {
        return $renderer->partial('formularium/form-component-type/friendly-captcha', ['form' => $form, 'formComponent' => $formComponent, 'data' => $data]);
    }

    public function formAddElements(Form $form, FormComponent $formComponent): void
    {
        $label = trim($formComponent->getSetting('label', ''));

        $form->add([
            'type' => 'Formularium\Form\Element\FriendlyCaptcha',
            'options' => [
                'label' => $label !== '' ? $label : null,
                'sitekey' => $formComponent->getSetting('sitekey'),
                'apikey' => $formComponent->getSetting('apikey'),
            ],
        ]);
    }
}
