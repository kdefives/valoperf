<?php


namespace App\EventSubscriber\Model;


use DateTimeInterface;

/**
 * Class RouteSiteMapped
 * @package App\EventSubscriber\Model
 *
 * This class is a representation of route which will be includes inside generated sitemap.
 */
class RouteSiteMapped
{
    /**
     * Available values for changefreq used in sitemap.
     */
    const CHANGE_FREQ_WEEKLY = 'weekly';
    const CHANGE_FREQ_MONTHLY = 'monthly';
    const CHANGE_FREQ_HOURLY = 'hourly';

    /**
     * @var string The route name (cf. controller annotation).
     */
    private string $routeName;

    /**
     * @var DateTimeInterface|null The data of last modification used in sitemap.
     */
    private ?DateTimeInterface $lastmod;

    /**
     * @var string|null The change frequency value used in sitemap.
     */
    private ?string $changefreq;

    /**
     * @var float|null The priority of the url used in sitemap.
     */
    private ?float $priority;

    /**
     * @var string The section used in sitemap for the url.
     */
    private string $section;

    /**
     * RouteSiteMapped constructor.
     * @param string $routeName
     * @param DateTimeInterface|null $lastmod
     * @param string|null $changefreq
     * @param float|null $priority
     * @param string $section
     */
    public function __construct(string $routeName,
                                ?DateTimeInterface $lastmod,
                                ?string $changefreq,
                                ?float $priority,
                                string $section = 'default')
    {
        $this->routeName = $routeName;
        $this->lastmod = $lastmod;
        $this->changefreq = $changefreq;
        $this->priority = $priority;
        $this->section = $section;
    }

    /**
     * @return string
     */
    public function getRouteName(): string
    {
        return $this->routeName;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getLastmod(): ?DateTimeInterface
    {
        return $this->lastmod;
    }

    /**
     * @return string|null
     */
    public function getChangefreq(): ?string
    {
        return $this->changefreq;
    }

    /**
     * @return float|null
     */
    public function getPriority(): ?float
    {
        return $this->priority;
    }

    /**
     * @return string
     */
    public function getSection(): string
    {
        return $this->section;
    }
}