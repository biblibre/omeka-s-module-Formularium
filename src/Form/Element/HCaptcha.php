<?php
namespace Formularium\Form\Element;

use Laminas\Form\Element;
use Laminas\Http\Client;
use Laminas\Http\PhpEnvironment\RemoteAddress;
use Laminas\InputFilter\InputProviderInterface;

class HCaptcha extends Element implements InputProviderInterface
{
    protected $attributes = [
        'name' => 'h-captcha-response',
    ];

    protected Client $client;

    public function setClient(Client $client): void
    {
        $this->client = $client;
    }

    public function getInputSpecification()
    {
        return [
            'name' => 'h-captcha-response',
            'required' => true,
            'validators' => [
                [
                    'name' => 'NotEmpty',
                    'options' => [
                        'messages' => [
                            'isEmpty' => 'You must verify that you are human by completing the CAPTCHA.', // @translate
                        ],
                    ],
                ],
                [
                    'name' => 'Callback',
                    'options' => [
                        'callback' => [$this, 'isValid'],
                        'messages' => [
                            'callbackValue' => 'Could not verify that you are a human.', // @translate
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Validate the CAPTCHA.
     *
     * @param string $value
     * @return bool
     */
    public function isValid($value): bool
    {
        $response = $this->client
            ->setUri('https://api.hcaptcha.com/siteverify')
            ->setMethod('POST')
            ->setParameterPost([
                'response' => $value,
                'secret' => $this->getOption('secret'),
                'sitekey' => $this->getOption('sitekey'),
                'remoteip' => (new RemoteAddress)->getIpAddress(),
            ])->send();
        $apiResponse = json_decode($response->getBody(), true);
        if ($apiResponse['success']) {
            return true;
        }
        return false;
    }
}
