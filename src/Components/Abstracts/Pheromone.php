<?php

namespace CaiqueCezar\Aco\Components\Abstracts;

use InvalidArgumentException;

/**
 * This is an abstract class representing pheromone in the Ant Colony Optimization algorithm.
 * It has methods that are specific to each problem.
 * Calibrate the abstract method to get better solutions.
 */
abstract class Pheromone
{
    protected float $initialPheromone;
    protected float $evaporationFee;

    /**
     * Pheromone constructor.
     *
     * @param float $initialPheromone The initial pheromone level. Must be greater than zero.
     * @param float $evaporationFee Fraction of pheromone removed on each evaporation, from 0 to 1.
     */
    public function __construct(float $initialPheromone, float $evaporationFee)
    {
        if ($initialPheromone <= 0) {
            throw new InvalidArgumentException('Initial pheromone must be greater than zero.');
        }

        if ($evaporationFee < 0 || $evaporationFee > 1) {
            throw new InvalidArgumentException('Evaporation fee must be between zero and one.');
        }

        $this->initialPheromone = $initialPheromone;
        $this->evaporationFee = $evaporationFee;
    }

    /**
     * Retrieves the initial pheromone level.
     *
     * @return float The initial pheromone level.
     */
    public function getInitialPheromone(): float
    {
        return $this->initialPheromone;
    }

    /**
     * Retrieves the evaporation fee for the pheromone.
     *
     * @return float The evaporation fee.
     */
    public function getEvaporationFee(): float
    {
        return $this->evaporationFee;
    }

    /**
     * Calculates the increase in pheromone level based on the objective reached.
     *
     * This is an abstract function; its implementation is specific to each problem.
     *
     * @param float $objectiveReached The objective reached, used to calculate the increase in pheromone.
     * @return float The calculated increase in pheromone level.
     */
    abstract public function calculatePheromoneIncreaseValue(float $objectiveReached): float;
}
