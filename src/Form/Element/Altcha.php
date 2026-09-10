<?php
namespace Formularium\Form\Element;

use Laminas\Form\Element;
use Laminas\Log\LoggerInterface;
use Laminas\InputFilter\InputProviderInterface;

class Altcha extends Element implements InputProviderInterface
{
    protected string $hmacSignatureSecret;
    protected string $hmacKeySignatureSecret;
    protected LoggerInterface $logger;

    public function setHmacSignatureSecret(string $hmacSignatureSecret): void
    {
        $this->hmacSignatureSecret = $hmacSignatureSecret;
    }

    public function setHmacKeySignatureSecret(string $hmacKeySignatureSecret): void
    {
        $this->hmacKeySignatureSecret = $hmacKeySignatureSecret;
    }

    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    public function getInputSpecification()
    {
        return [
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

    public function isValid($value): bool
    {
        try {
            require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

            $pbkdf2 = new \AltchaOrg\Altcha\Algorithm\Pbkdf2();
            $altcha = new \AltchaOrg\Altcha\Altcha(
                hmacSignatureSecret: $this->hmacSignatureSecret,
                hmacKeySignatureSecret: $this->hmacKeySignatureSecret,
            );
            $options = new \AltchaOrg\Altcha\VerifySolutionOptions(
                payload: $value,
                algorithm: $pbkdf2,
            );
            $result = $altcha->verifySolution($options);

            return $result->verified;
        } catch (\Exception $e) {
            $this->logger->err($e->getMessage());
        }

        return false;
    }
}
