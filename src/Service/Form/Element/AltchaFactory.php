<?php
namespace Formularium\Service\Form\Element;

use Formularium\Form\Element\Altcha;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Interop\Container\ContainerInterface;

class AltchaFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $serviceLocator, $requestedName, ?array $options = null)
    {
        $settings = $serviceLocator->get('Omeka\Settings');

        $element = new Altcha(null, $options ?? []);

        $element->setLogger($serviceLocator->get('Omeka\Logger'));
        $element->setHmacSignatureSecret($settings->get('formularium_altcha_hmac_signature_secret'));
        $element->setHmacKeySignatureSecret($settings->get('formularium_altcha_hmac_key_signature_secret'));

        return $element;
    }
}
