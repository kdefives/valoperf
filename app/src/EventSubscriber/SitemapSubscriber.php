<?php


namespace App\EventSubscriber;


use App\EventSubscriber\Model\RouteSiteMapped;
use Presta\SitemapBundle\Event\SitemapPopulateEvent;
use Presta\SitemapBundle\Service\UrlContainerInterface;
use Presta\SitemapBundle\Sitemap\Url\UrlConcrete;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

/**
 * Class SitemapSubscriber
 * @package App\EventSubscriber
 *
 * This subscriber is used to dump/generate the sitemap.
 */
class SitemapSubscriber implements EventSubscriberInterface
{
    /**
     * @var array<RouteSiteMapped>
     */
    private array $routesToAddToSitemap;

    /**
     * @var UrlGeneratorInterface
     */
    private UrlGeneratorInterface $urlGenerator;

    /**
     * @var array<string>
     */
    private array $supportedLocales;

    /**
     * SitemapSubscriber constructor.
     * @param UrlGeneratorInterface $urlGenerator
     * @param string $supportedLocales
     */
    public function __construct(UrlGeneratorInterface $urlGenerator, string $supportedLocales)
    {
        $this->urlGenerator = $urlGenerator;
        $this->supportedLocales = explode('|', $supportedLocales);

        // Initialise routes will be included inside sitemap
        $this->initRoutesToAddToSitemap();
    }

    /**
     * @return array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            SitemapPopulateEvent::ON_SITEMAP_POPULATE => 'populate',
        ];
    }

    public function populate(SitemapPopulateEvent $event): void
    {
        $this->registerStaticPages($event->getUrlContainer());
    }

    /**
     * Initialized routes that will be included inside sitemap.
     *
     * Note: Add routes in this function to add a route inside sitemap.
     */
    private function initRoutesToAddToSitemap(): void
    {
        // Add homepage
        $this->routesToAddToSitemap[] = new RouteSiteMapped('homepage.display',
            null, RouteSiteMapped::CHANGE_FREQ_WEEKLY, 1);

        // Add aboutus page
        $this->routesToAddToSitemap[] = new RouteSiteMapped('about.display',
            null, RouteSiteMapped::CHANGE_FREQ_WEEKLY, 0.5);

        // Add privacy policy page
        $this->routesToAddToSitemap[] = new RouteSiteMapped('privacyPolicy.display',
            null, RouteSiteMapped::CHANGE_FREQ_WEEKLY, 0.5);

        // Add cookie consent page
        $this->routesToAddToSitemap[] = new RouteSiteMapped('cookie.display',
            null, RouteSiteMapped::CHANGE_FREQ_MONTHLY, 0.3);
    }

    /**
     * @param UrlContainerInterface $urls
     */
    private function registerStaticPages(UrlContainerInterface $urls): void
    {
        // Loop all available locales
        foreach ($this->supportedLocales as $locale)
        {
            // Loop all routes that we want to add inside sitemap
            foreach ($this->routesToAddToSitemap as $routeSiteMapped)
            {
                $urls->addUrl(
                    new UrlConcrete(
                        $this->urlGenerator->generate(
                            $routeSiteMapped->getRouteName(),
                            ['_locale' => $locale],
                            UrlGeneratorInterface::ABSOLUTE_URL
                        ),
                        $routeSiteMapped->getLastmod(),
                        $routeSiteMapped->getChangefreq(),
                        $routeSiteMapped->getPriority()
                    ),
                    $routeSiteMapped->getSection()
                );
            }
        }
    }
}