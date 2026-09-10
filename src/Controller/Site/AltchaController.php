<?php
namespace Formularium\Controller\Site;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\JsonModel;

class AltchaController extends AbstractActionController
{
    public function challengeAction()
    {
        require_once dirname(__DIR__, 3) . '/vendor/autoload.php';

        $pbkdf2 = new \AltchaOrg\Altcha\Algorithm\Pbkdf2();
        $altcha = new \AltchaOrg\Altcha\Altcha(
            hmacSignatureSecret: $this->settings()->get('formularium_altcha_hmac_signature_secret'),
            hmacKeySignatureSecret: $this->settings()->get('formularium_altcha_hmac_key_signature_secret'),
        );

        $createChallengeOptions = new \AltchaOrg\Altcha\CreateChallengeOptions(
            algorithm: $pbkdf2,
            cost: 5000,
            counter: random_int(5000, 10000),
            expiresAt: time() + 600,
        );
        $challenge = $altcha->createChallenge($createChallengeOptions);

        return new JsonModel($challenge->toArray());
    }
}
