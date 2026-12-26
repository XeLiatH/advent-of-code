<?php

use App\SolutionInterface;

return new class () implements SolutionInterface {
    public function solve(string $data): string
    {
        $program = str_split($data);

        $currentColor = 'r';
        $totalDistance = 0;

        $positions = [
            'r' => 0,
            'o' => 1,
            'y' => 2,
            'g' => 3,
            'b' => 4,
            'v' => 5,
        ];

        $cycleLength = count($positions);

        foreach ($program as $waypoint) {
            if ($currentColor === $waypoint) {
                $totalDistance += $cycleLength;
            } else {
                $from = $positions[$currentColor];
                $to = $positions[$waypoint];

                $isNextCycle = $to < $from;

                if ($isNextCycle) {
                    $totalDistance += ($cycleLength - $from) + $to;
                } else {
                    $totalDistance += abs($from - $to);
                }

            }

            $currentColor = $waypoint;
        }

        return (string)$totalDistance;
    }
};
