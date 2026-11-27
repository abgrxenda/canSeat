<?php

/**
 * Checks whether every guest can be seated at one of two tables so that no
 * pair of guests who cannot sit together ends up at the same table.
 *
 * This is a two-coloring problem: each guest gets table 0 or table 1, and
 * every conflict pair must get different tables. It is possible exactly when
 * the conflict pairs contain no cycle with an odd number of guests (for
 * example three guests who all conflict with each other).
 *
 * Rules:
 * - Guests are identified by their exact name. Duplicate names in $guests
 *   are treated as one guest.
 * - A pair that mentions someone who is not in $guests is ignored, because
 *   that person is not being seated.
 * - A pair of a guest with themselves can never be satisfied, so the answer
 *   is false.
 * - Pairs are unordered: ['Ang', 'Ben'] and ['Ben', 'Ang'] mean the same.
 * - Names are compared as strings, so 1 and '1' are the same guest.
 *
 * Time: O(G + P) for G guests and P pairs. It uses a loop instead of
 * recursion, so very large guest lists cannot overflow the call stack.
 *
 * @param string[]                $guests    Everyone who needs a seat.
 * @param array<int, array{0: string, 1: string}> $conflicts Pairs of guests
 *                                           who cannot sit at the same table.
 * @return bool True if two tables are enough, false otherwise.
 *
 * @example
 * canSeat(['Ang', 'Ben', 'Cam'], [['Ang', 'Ben'], ['Ben', 'Cam']]);                    // true
 * canSeat(['Ang', 'Ben', 'Cam'], [['Ang', 'Ben'], ['Ben', 'Cam'], ['Cam', 'Ang']]);   // false
 * canSeat(['Ang', 'Ben', 'Cam'], []);                                                  // true
 */
function canSeat(array $guests, array $conflicts): bool
{
    // PHP turns numeric-looking array keys into integers, so every name is
    // cast to string and used only as a key, never read back from a key.
    $known   = [];
    $enemies = [];

    foreach ($guests as $guest) {
        $name           = (string) $guest;
        $known[$name]   = $name;
        $enemies[$name] = [];
    }

    foreach ($conflicts as $pair) {
        $a = (string) $pair[0];
        $b = (string) $pair[1];

        if (!isset($known[$a]) || !isset($known[$b])) {
            continue;
        }
        if ($a === $b) {
            return false;
        }
        $enemies[$a][] = $b;
        $enemies[$b][] = $a;
    }

    $table = [];

    foreach ($known as $start) {
        if (isset($table[$start])) {
            continue;
        }

        $table[$start] = 0;
        $queue         = [$start];

        for ($head = 0; $head < count($queue); $head++) {
            $guest = $queue[$head];
            $other = 1 - $table[$guest];

            foreach ($enemies[$guest] as $enemy) {
                if (!isset($table[$enemy])) {
                    $table[$enemy] = $other;
                    $queue[]       = $enemy;
                } elseif ($table[$enemy] !== $other) {
                    return false;
                }
            }
        }
    }

    return true;
}
