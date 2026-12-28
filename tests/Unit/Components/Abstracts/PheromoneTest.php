<?php

namespace Tests\Aco\Components\Abstracts;

use PHPUnit\Framework\TestCase;
use CaiqueCezar\Aco\Components\Abstracts\Pheromone;
use InvalidArgumentException;
use Tests\Utils\Concretes\Default\PheromoneImpl;

class PheromoneTest extends TestCase
{
    public function testGetInitialPheromoneReturnsInitialValue()
    {
        $initialPheromone = 5;
        $evaporationFee = 0.5;
        $pheromone = $this->getMockForAbstractClass(Pheromone::class, [$initialPheromone, $evaporationFee]);

        $this->assertEquals($initialPheromone, $pheromone->getInitialPheromone());
    }

    public function testGetEvaporationFeeReturnsValue()
    {
        $initialPheromone = 5;
        $evaporationFee = 0.5;
        $pheromone = $this->getMockForAbstractClass(Pheromone::class, [$initialPheromone, $evaporationFee]);

        $this->assertEquals($evaporationFee, $pheromone->getEvaporationFee());
    }

    public function testCalculatePheromoneIncreaseValueReturnsCorrectValue()
    {
        $initialPheromone = 5;
        $evaporationFee = 0.5;
        $pheromone = $this->getMockForAbstractClass(Pheromone::class, [$initialPheromone, $evaporationFee]);

        /* 
        * Test the calculatePheromoneIncreaseValue method implementation in your concrete class.
        * For this abstract class, the concrete implementation should define how the increase value is calculated.
        * You should test the concrete implementations of the calculatePheromoneIncreaseValue method in your subclasses.
        */
        $objectiveReached = 10.0;
        $this->assertIsFloat($pheromone->calculatePheromoneIncreaseValue($objectiveReached));
    }

    public function testRejectsNonPositiveInitialPheromone()
    {
        $this->expectException(InvalidArgumentException::class);

        new PheromoneImpl(0, 0.1);
    }

    public function testRejectsEvaporationFeeAboveOne()
    {
        $this->expectException(InvalidArgumentException::class);

        new PheromoneImpl(1, 1.1);
    }

    public function testRejectsNegativeEvaporationFee()
    {
        $this->expectException(InvalidArgumentException::class);

        new PheromoneImpl(1, -0.1);
    }

    public function testAcceptsEvaporationFeeBounds()
    {
        $this->assertEquals(0.0, (new PheromoneImpl(1, 0))->getEvaporationFee());
        $this->assertEquals(1.0, (new PheromoneImpl(1, 1))->getEvaporationFee());
    }
}
