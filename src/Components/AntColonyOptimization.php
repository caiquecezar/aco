<?php

namespace CaiqueCezar\Aco\Components;

use CaiqueCezar\Aco\Components\Abstracts\Solution;
use CaiqueCezar\Aco\Exceptions\SolutionNotFoundException;

class AntColonyOptimization
{
    private Context $context;
    private int $totalAnts;
    private ObjectiveDirection $direction;

    /**
     * Constructor for AntColonyOptimization class.
     *
     * @param Context $context The context for the optimization algorithm.
     * @param int $totalAnts The total number of ants to be used in the algorithm.
     * @param ObjectiveDirection $direction Whether a higher or lower objective is better.
     */
    public function __construct(
        Context $context,
        int $totalAnts,
        ObjectiveDirection $direction = ObjectiveDirection::Maximize,
    ) {
        $this->context = $context;
        $this->totalAnts = $totalAnts;
        $this->direction = $direction;
    }

    /**
     * Executes the Ant Colony Optimization algorithm.
     *
     * @param int $initialPosition The initial position for the ants. Default is -1.
     * @return Solution The best solution found by the algorithm.
     * @throws SolutionNotFoundException If unable to find a solution.
     */
    public function run(int $initialPosition = -1): Solution
    {
        $bestSolution = null;
        $bestSolutionValue = null;

        for ($i = 0; $i < $this->totalAnts; $i++) {
            $solution = $this->context->releaseAnt($initialPosition);

            if (!$solution->isValidSolution()) {
                continue;
            }

            $solutionValue = $solution->calculateObjective();

            if ($this->isBetter($solutionValue, $bestSolutionValue)) {
                $bestSolution = $solution;
                $bestSolutionValue = $solutionValue;
            }

            $this->context->updatePathsPheromone($solution, $solutionValue);
        }

        if (!$bestSolution) {
            throw new SolutionNotFoundException();
        }

        return $bestSolution;
    }

    private function isBetter(float $candidate, ?float $currentBest): bool
    {
        if ($currentBest === null) {
            return true;
        }

        if ($this->direction === ObjectiveDirection::Maximize) {
            return $candidate > $currentBest;
        }

        return $candidate < $currentBest;
    }
}
