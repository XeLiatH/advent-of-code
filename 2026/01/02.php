<?php

use App\SolutionInterface;

return new class () implements SolutionInterface {
    public function solve(string $data): string
    {
        $lines = preg_split('/\R/', $data);

        $frequencies = [];

        // note: array_count_values exists and is good to be aware of
        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }

            $key = intval($line);

            if (!array_key_exists($key, $frequencies)) {
                $frequencies[$key] = 0;
            }

            $frequencies[$key]++;
        }

        asort($frequencies);

        $threeLeastCommonMultiplied = array_product(
            array_slice(
                array_keys($frequencies),
                0,
                3,
            )
        );

        return (string) $threeLeastCommonMultiplied;
    }
};
