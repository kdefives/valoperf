<?php


namespace App\EventSubscriber;


use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Class LocaleSubscriber
 * @package App\EventSubscriber
 *
 * This subscriber is managing the locale in User session and detect
 * the preferred language for the user during the first connection.
 */
class LocaleSubscriber implements EventSubscriberInterface
{

    private string $defaultLocale;

    /**
     * @var array<string>
     */
    private array $supportedLocales;

    /**
     * LocaleSubscriber constructor.
     * @param string $defaultLocale
     * @param string $supportedLocales
     */
    public function __construct(string $supportedLocales, string $defaultLocale = 'en')
    {
        $this->defaultLocale = $defaultLocale;
        $this->supportedLocales = explode('|', $supportedLocales);
    }

    /**
     * @param RequestEvent $event
     */
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        // If not previous session found
        if (!$request->hasPreviousSession()) {

            // try to see if the locale has been set as a _locale routing parameter
            if ($locale = $request->attributes->get('_locale'))
            {
                $request->getSession()->set('_locale', $locale);
            }else{

                // try to see if user have preferred language
                if($preferredLanguage = $request->getPreferredLanguage($this->supportedLocales))
                {
                    $request->getSession()->set('_locale', $preferredLanguage);

                    // Set the local with the prefered language
                    $request->setLocale($request->getSession()->get('_locale', $this->defaultLocale));
                }
            }
        }else{

            // Here, a session has been found
            // try to see if the locale has been set as a _locale routing parameter
            if ($locale = $request->attributes->get('_locale'))
            {
                $request->getSession()->set('_locale', $locale);
            } else {

                // if no explicit locale has been set on this request,
                // use one from the session
                $request->setLocale($request->getSession()->get('_locale', $this->defaultLocale));
            }
        }
    }

    /**
     * @inheritDoc
     */
    public static function getSubscribedEvents()
    {
        return [
            // must be registered before (i.e. with a higher priority than) the default Locale listener
            KernelEvents::REQUEST => [['onKernelRequest', 20]],
        ];
    }
}