<?php


namespace App\EventSubscriber;


use App\EventSubscriber\Model\RouteSiteMapped;
use App\Repository\PlayerRepository;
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

    private PlayerRepository $playerRepository;

    /**
     * SitemapSubscriber constructor.
     * @param UrlGeneratorInterface $urlGenerator
     * @param PlayerRepository $playerRepository
     * @param string $supportedLocales
     */
    public function __construct(UrlGeneratorInterface $urlGenerator,
                                PlayerRepository $playerRepository,
                                string $supportedLocales)
    {
        $this->urlGenerator = $urlGenerator;
        $this->playerRepository = $playerRepository;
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

    /**
     * @param SitemapPopulateEvent $event
     */
    public function populate(SitemapPopulateEvent $event): void
    {
        // Register static page
        $this->registerStaticPages($event->getUrlContainer());

        // Register public stats pages
        $this->registerPublicStatsPages($event->getUrlContainer());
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
     *
     * This function register static pages.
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

    /**
     * @param UrlContainerInterface $urls
     *
     * This function register public stats pages for all players who enable the
     * stats sharing.
     */
    private function registerPublicStatsPages(UrlContainerInterface $urls): void
    {
        $players = $this->playerRepository->findBy(
            ['hasPublicStats' => true],
            ['id' => 'ASC']
        );

        foreach ($this->supportedLocales as $locale)
        {
            foreach ($players as $player)
            {
                $urls->addUrl(
                    new UrlConcrete(
                        $this->urlGenerator->generate(
                            'public.statistics.display',
                            [
                                '_locale' => $locale,
                                'id' => $player->getId()
                            ],
                            UrlGeneratorInterface::ABSOLUTE_URL
                        ),
                        null,
                        RouteSiteMapped::CHANGE_FREQ_HOURLY,
                        0.8
                    ),
                    'default'
                );
            }
        }
    }
}