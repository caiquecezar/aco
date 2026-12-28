<?php

namespace CaiqueCezar\Aco\Components;

/**
 * Whether a higher or a lower objective value is the better solution.
 */
enum ObjectiveDirection
{
    case Maximize;
    case Minimize;
}
