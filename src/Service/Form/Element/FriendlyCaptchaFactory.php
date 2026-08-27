<?php
namespace Formularium\Service\Form\Element;

use Formularium\Form\Element\FriendlyCaptcha;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Interop\Container\ContainerInterface;

class FriendlyCaptchaFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        $element = new FriendlyCaptcha(null, $options ?? []);

        $element->setClient($serviceLocator->get('Omeka\HttpClient'));

        return $element;
    }
}
