<?php

namespace App\EventSubscriber;

use App\Entity\Player;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;
use Symfony\Component\Security\Http\SecurityEvents;

/**
 * Class AuthenticationSubscriber
 * @package App\EventSubscriber
 *
 * This subscriber is used to detect a login (using RSO or Remember me cookie) in order to store the last login
 * date in User database.
 */
class AuthenticationSubscriber implements EventSubscriberInterface
{
    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $em;

    /**
     * AuthenticationSubscriber constructor.
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    /**
     * @return string[]
     */
    public static function getSubscribedEvents(): array
    {
        return [
            SecurityEvents::INTERACTIVE_LOGIN => 'onSecurityInteractiveLogin'
        ];
    }

    /**
     * @param InteractiveLoginEvent $event
     */
    public function onSecurityInteractiveLogin(InteractiveLoginEvent $event) : void
    {
        /** @var Player $loggedPlayer */
        $loggedPlayer = $event->getAuthenticationToken()->getUser();

        // Update last login date each time the player connects
        $loggedPlayer->setLastLoginAt();

        $this->em->persist($loggedPlayer);
        $this->em->flush();
    }
}
