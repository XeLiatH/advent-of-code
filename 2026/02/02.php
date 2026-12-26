<?php

use App\SolutionInterface;

return new class () implements SolutionInterface {
    public function solve(string $data): string
    {
        $frequencies = [
            'r' => 0,
            'v' => 0,
            'b' => 0,
            'g' => 0,
            'y' => 0,
            'o' => 0,
        ];

        $length = strlen($data);

        for ($i = 0; $i < $length; $i++) {
            $frequencies[$data[$i]]++;
        }

        $cycleLength = count($frequencies);
        $totalDistance = 0;

        $skipped = -1;
        foreach ($frequencies as $frequency) {
            if ($frequency <= 0) {
                $skipped++;
                continue;
            }

            $totalDistance += $cycleLength * $frequency - $skipped - 1;

            $skipped = 0;
        }

        return (string)$totalDistance;
    }
};
