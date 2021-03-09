<?php


namespace App\Security;

use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\OAuth2ClientInterface;
use KnpU\OAuth2ClientBundle\Security\Authenticator\SocialAuthenticator;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use League\OAuth2\Client\Provider\RiotUser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

/**
 * Class RiotAuthenticator used for Riot RSO authentication using knpuniversity/oauth2-client-bundle
 * @package App\Security
 */
class RiotAuthenticator extends SocialAuthenticator
{
    use TargetPathTrait;

    private ClientRegistry $clientRegistry;
    private EntityManagerInterface $em;
    private RouterInterface $router;

    public function __construct(ClientRegistry $clientRegistry,
                                EntityManagerInterface $em,
                                RouterInterface $router)
    {
        $this->clientRegistry = $clientRegistry;
        $this->em = $em;
        $this->router = $router;
    }

    public function supports(Request $request)
    {
        // continue ONLY if the current ROUTE matches the check ROUTE
        return $request->attributes->get('_route') === 'connect_riot_check';
    }

    public function getCredentials(Request $request)
    {
        // this method is only called if supports() returns true

        // For Symfony lower than 3.4 the supports method need to be called manually here:
        // if (!$this->supports($request)) {
        //     return null;
        // }

        return $this->fetchAccessToken($this->getRiotClient());
    }

    public function getUser($credentials, UserProviderInterface $userProvider)
    {
         /** @var RiotUser $riotUser */
        $riotUser = $this->getRiotClient()
            ->fetchUserFromToken($credentials);

        // We check we have a matching user
        /** @var Player|null $existingPlayer */
        $existingPlayer = $this->em->getRepository(Player::class)->findOneBy(
            ['puuid' => $riotUser->getPuuid()]
        );

        if ($existingPlayer !== null) { //Player already exists in database

            // Check if gameName and/or tagLine
            if ($existingPlayer->getGameName() != $riotUser->getGameName()
                || $existingPlayer->getTagLine() != $riotUser->getTagLine()) {
                $existingPlayer = $this->updateExistingUserGameNameTagLine($existingPlayer,
                    $riotUser);
            }

            return $existingPlayer;
        }

        // Register the user for first connection
        return $this->registerUser($riotUser);

        // If return null, login should fail
        //return null;
    }

    /**
     * @param Player $existingPlayer Player will be updated in database.
     * @param RiotUser $riotUser User data used to update the $existingPlayer in database
     * @return Player Return the player refreshed.
     *
     * Update the gameName and TagLine of existing player in database and return the player
     * updated.
     */
    private function updateExistingUserGameNameTagLine(Player $existingPlayer,
                                                       RiotUser $riotUser) : Player
    {
        $existingPlayer->setGameName($riotUser->getGameName());
        $existingPlayer->setTagLine($riotUser->getTagLine());

        $this->em->persist($existingPlayer);
        $this->em->flush();

        return $existingPlayer;
    }

    /**
     * @param RiotUser $riotUser User data used to create the Player in database
     * @return Player Return the player registered.
     *
     * Create the player in database and return the player created.
     */
    private function registerUser(RiotUser $riotUser) : Player
    {
        $newPlayer = new Player();

        $newPlayer->setPuuid($riotUser->getPuuid());
        $newPlayer->setGameName($riotUser->getGameName());
        $newPlayer->setTagLine($riotUser->getTagLine());

        $this->em->persist($newPlayer);
        $this->em->flush();

        return $newPlayer;
    }

    /**
     * @return OAuth2ClientInterface
     */
    private function getRiotClient()
    {
        return $this->clientRegistry
            // "facebook_main" is the key used in config/packages/knpu_oauth2_client.yaml
            ->getClient('riot_oauth');
    }

    public function onAuthenticationSuccess(Request $request,
                                            TokenInterface $token,
                                            string $providerKey): RedirectResponse
    {
        // Get initial target URI before redirection to RSO (login page or refresh token)
        $targetPath = $this->getTargetPath($request->getSession(), $providerKey);

        // Redirect to homepage by default
        if (!$targetPath) {
            $targetPath = $this->router->generate('homepage.display');
        }

        return new RedirectResponse($targetPath);

        // or, on success, let the request continue to be handled by the controller
        //return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception)
    {
        //$message = strtr($exception->getMessageKey(), $exception->getMessageData());
        //return new Response($message, Response::HTTP_FORBIDDEN);

        // Redirect to homepage
        return new RedirectResponse(
            '/', // might be the site, where player choose their oauth provider
        );
    }

    /**
     * Called when authentication is needed, but it's not sent.
     * This redirects to the 'login'.
     * @param Request $request
     * @param AuthenticationException|null $authException
     * @return RedirectResponse
     */
    public function start(Request $request, AuthenticationException $authException = null)
    {
        return new RedirectResponse(
            '/connect/', // might be the site, where player choose their oauth provider
            Response::HTTP_TEMPORARY_REDIRECT
        );
    }
}