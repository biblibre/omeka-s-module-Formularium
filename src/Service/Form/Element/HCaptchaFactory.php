<?php
namespace Formularium\Service\Form\Element;

use Formularium\Form\Element\HCaptcha;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Interop\Container\ContainerInterface;

class HCaptchaFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        $element = new HCaptcha(null, $options ?? []);

        $element->setClient($serviceLocator->get('Omeka\HttpClient'));

        return $element;
    }
}
