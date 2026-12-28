<?php

namespace CaiqueCezar\Aco\Components\Collections;

use CaiqueCezar\Aco\Components\Abstracts\Node;
use CaiqueCezar\Aco\Components\Abstracts\Solution;
use CaiqueCezar\Aco\Components\Path;
use CaiqueCezar\Aco\Exceptions\NextNodeNotFoundException;
use CaiqueCezar\Aco\Utils\Traits\CheckPaths;

class PathCollection
{
    use CheckPaths;

    /**
     * A mapped variable with the paths represented by an matrix
     * 
     * $this->paths[initialNode][finalNode] represents one Path
     */
    private array $paths;

    /**
     * PathCollection constructor.
     *
     * @param array $paths An array of paths to initialize the PathCollection.
     */
    public function __construct(array $paths)
    {
        $this->checkPaths($paths);

        foreach ($paths as $path) {
            $this->addPath($path);
        }
    }

    /**
     * Adds a path to the collection.
     *
     * @param Path $path The path to add.
     * @return void
     */
    public function addPath(Path $path): void
    {
        $this->paths[$path->getInitialNode()][$path->getFinalNode()] = $path;
    }

    /**
     * Retrieves all paths in the collection.
     *
     * @return array All paths in the collection.
     */
    public function getPaths(): array
    {
        return $this->paths;
    }

    /**
     * Find the Path object representing the path between two nodes.
     *
     * @param int $initialNode The ID of the initial node.
     * @param int $finalNode The ID of the final node.
     * @return Path|false The Path object if found, false otherwise.
     */
    public function findPath(int $initialNodeId, int $finalNodeId): Path|false
    {
        if (!empty($this->paths[$initialNodeId][$finalNodeId])) {
            return $this->paths[$initialNodeId][$finalNodeId];
        }

        if (!empty($this->paths[$finalNodeId][$initialNodeId])) {
            return $this->paths[$finalNodeId][$initialNodeId];
        }

        return false;
    }

    /**
     * Evaporates every path, then deposits pheromone on the solution.
     *
     * The objective value is the one already calculated for this solution.
     *
     * @param Solution $solution The solution.
     * @param float $solutionValue Objective value used to scale the deposit.
     * @return void
     */
    public function updatePheromone(Solution $solution, float $solutionValue): void
    {
        $this->evaporateAll();
        $this->deposit($solution, $solutionValue);
    }

    /**
     * Evaporates the pheromone of every path.
     *
     * @return void
     */
    public function evaporateAll(): void
    {
        foreach ($this->paths as $pathsLine) {
            foreach ($pathsLine as $path) {
                /** @var Path $path */
                $path->evapore();
            }
        }
    }

    /**
     * Deposits pheromone on each edge of the solution.
     *
     * @param Solution $solution The solution.
     * @param float $solutionValue Objective value used to scale the deposit.
     * @return void
     */
    public function deposit(Solution $solution, float $solutionValue): void
    {
        $solutionNodes = $solution->getNodes();

        for ($i = 0; $i < count($solutionNodes) - 1; $i++) {
            /** @var Node $initialNode */
            $initialNode = $solutionNodes[$i];

            /** @var Node $finalNode */
            $finalNode = $solutionNodes[$i + 1];

            $path = $this->findPath($initialNode->getId(), $finalNode->getId());

            $path->increasePheromone($solutionValue);
        }
    }

    /**
     * Given an array of pheromones, find randomly a next node to visit.
     * 
     * The method may throw a NextNodeNotFoundException if it fails to find a suitable node.
     * 
     * @param int $fromNode The ID of the current node.
     * @param array $toNodes An array of IDs representing the nodes to choose from.
     * @return int The ID of the next node to visit.
     * @throws NextNodeNotFoundException If no suitable node is found.
     */
    public function findNextNodeFollowingPheromone(int $fromNode, array $toNodes): int
    {
        $mappedPheromones = [];
        foreach ($toNodes as $toNode) {
            $path = $this->findPath($fromNode, $toNode);

            if ($path) {
                $mappedPheromones[$toNode] = $path->getPheromone();
            }
        }

        return $this->chooseNode($mappedPheromones);
    }

    /**
     * Picks a node with probability proportional to its pheromone.
     *
     * The draw is uniform on the half-open interval [0, total).
     *
     * @param array $mappedPheromones Node id mapped to its pheromone weight.
     * @return int The chosen node id.
     * @throws NextNodeNotFoundException If every weight is zero or missing.
     */
    protected function chooseNode(array $mappedPheromones): int
    {
        $totalPheromone = 0.0;
        foreach ($mappedPheromones as $mappedPheromone) {
            $totalPheromone += $mappedPheromone;
        }

        if ($totalPheromone <= 0) {
            throw new NextNodeNotFoundException();
        }

        $draw = $this->randomUnit() * $totalPheromone;
        $cumulative = 0.0;
        $lastPositiveNode = null;

        foreach ($mappedPheromones as $nodeId => $mappedPheromone) {
            if ($mappedPheromone <= 0) {
                continue;
            }

            $lastPositiveNode = $nodeId;
            $cumulative += $mappedPheromone;

            if ($draw < $cumulative) {
                return $nodeId;
            }
        }

        if ($lastPositiveNode !== null) {
            return $lastPositiveNode;
        }

        throw new NextNodeNotFoundException();
    }

    /**
     * Returns a uniform value in the half-open interval [0, 1).
     *
     * @return float
     */
    protected function randomUnit(): float
    {
        return mt_rand() / (mt_getrandmax() + 1);
    }
}
