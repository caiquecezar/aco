<?php

namespace Tests\Components;

use CaiqueCezar\Aco\Components\Abstracts\Solution;
use PHPUnit\Framework\TestCase;
use CaiqueCezar\Aco\Components\AntColonyOptimization;
use CaiqueCezar\Aco\Components\Context;
use CaiqueCezar\Aco\Components\ObjectiveDirection;
use CaiqueCezar\Aco\Exceptions\SolutionNotFoundException;

class AntColonyOptimizationTest extends TestCase
{
    public function testRunMethodReturnsSolution()
    {
        $solutionMock = $this->createMock(Solution::class);
        $solutionMock->expects($this->exactly(10))
            ->method('isValidSolution')
            ->willReturn(true);
        $solutionMock->expects($this->exactly(10))
            ->method('calculateObjective')
            ->willReturn(10.0);

        $contextMock = $this->createMock(Context::class);
        $contextMock->expects($this->exactly(10))
            ->method('releaseAnt')
            ->willReturn($solutionMock);
        $contextMock->expects($this->exactly(10))
            ->method('updatePathsPheromone');

        $totalAnts = 10;
        $aco = new AntColonyOptimization($contextMock, $totalAnts);

        $this->assertInstanceOf(Solution::class, $aco->run());
    }

    public function testRunMethodThrowsExceptionWhenNoSolutionFound()
    {
        $solutionMock = $this->createMock(Solution::class);
        $solutionMock->expects($this->exactly(10))
            ->method('isValidSolution')
            ->willReturn(false);
        $solutionMock->expects($this->exactly(0))
            ->method('calculateObjective');

        $contextMock = $this->createMock(Context::class);
        $contextMock->expects($this->exactly(10))
            ->method('releaseAnt')
            ->willReturn($solutionMock);

        $totalAnts = 10;
        $aco = new AntColonyOptimization($contextMock, $totalAnts);

        $this->expectException(SolutionNotFoundException::class);
        $aco->run();
    }

    public function testRunKeepsZeroWhenItIsTheBestObjective()
    {
        $best = $this->solutionWithObjective(0.0);
        $worse = $this->solutionWithObjective(-5.0);

        $calls = [];
        $context = $this->createMock(Context::class);
        $context->method('releaseAnt')->willReturnOnConsecutiveCalls($best, $worse);
        $context->expects($this->exactly(2))
            ->method('updatePathsPheromone')
            ->willReturnCallback(function (Solution $solution, float $solutionValue) use (&$calls) {
                $calls[] = [$solution, $solutionValue];
            });

        $aco = new AntColonyOptimization($context, 2);

        $this->assertSame($best, $aco->run());
        $this->assertSame([[$best, 0.0], [$worse, -5.0]], $calls);
    }

    public function testRunMinimizesObjective()
    {
        $high = $this->solutionWithObjective(5.0);
        $low = $this->solutionWithObjective(1.0);

        $context = $this->createMock(Context::class);
        $context->method('releaseAnt')->willReturnOnConsecutiveCalls($high, $low);

        $aco = new AntColonyOptimization($context, 2, ObjectiveDirection::Minimize);

        $this->assertSame($low, $aco->run());
    }

    public function testRunKeepsTheFirstSolutionOnATie()
    {
        $first = $this->solutionWithObjective(4.0);
        $second = $this->solutionWithObjective(4.0);

        $context = $this->createMock(Context::class);
        $context->method('releaseAnt')->willReturnOnConsecutiveCalls($first, $second);

        $aco = new AntColonyOptimization($context, 2);

        $this->assertSame($first, $aco->run());
    }

    public function testRunCalculatesTheObjectiveOncePerSolution()
    {
        $solution = $this->createMock(Solution::class);
        $solution->expects($this->once())->method('isValidSolution')->willReturn(true);
        $solution->expects($this->once())->method('calculateObjective')->willReturn(3.0);

        $context = $this->createMock(Context::class);
        $context->method('releaseAnt')->willReturn($solution);
        $context->expects($this->once())
            ->method('updatePathsPheromone')
            ->with($solution, 3.0);

        $aco = new AntColonyOptimization($context, 1);

        $this->assertSame($solution, $aco->run());
    }

    private function solutionWithObjective(float $objective): Solution
    {
        $solution = $this->createMock(Solution::class);
        $solution->method('isValidSolution')->willReturn(true);
        $solution->method('calculateObjective')->willReturn($objective);

        return $solution;
    }
}
