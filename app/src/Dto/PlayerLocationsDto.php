<?php


namespace App\Dto;

/**
 * Class PlayerLocationsDto
 * @package App\Dto
 */
class PlayerLocationsDto
{

    /**
     * @var string $puuid
     */
    private $puuid;

    /**
     * @var float $viewRadians
     */
    private $viewRadians;

    /**
     * @var LocationDto $location
     */
    private $location;

    /**
     * @return string
     */
    public function getPuuid(): string
    {
        return $this->puuid;
    }

    /**
     * @param string $puuid
     */
    public function setPuuid(string $puuid): void
    {
        $this->puuid = $puuid;
    }

    /**
     * @return float
     */
    public function getViewRadians(): float
    {
        return $this->viewRadians;
    }

    /**
     * @param float $viewRadians
     */
    public function setViewRadians(float $viewRadians): void
    {
        $this->viewRadians = $viewRadians;
    }

    /**
     * @return LocationDto
     */
    public function getLocation(): LocationDto
    {
        return $this->location;
    }

    /**
     * @param LocationDto $location
     */
    public function setLocation(LocationDto $location): void
    {
        $this->location = $location;
    }
}