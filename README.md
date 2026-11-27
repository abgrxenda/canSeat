# canSeat

![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript)
![TypeScript](https://img.shields.io/badge/TypeScript-4.x%2B-3178C6?logo=typescript&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![No Dependencies](https://img.shields.io/badge/dependencies-none-brightgreen)
![License](https://img.shields.io/badge/license-MIT-blue)
![Cassidoo.co](https://img.shields.io/badge/Cassidoo.co-Newsletter-yellow)

## Cassidoo Newsletter Mon, 23 Nov 2026

You have two tables, a list of guests, and pairs of guests who cannot sit at the same table. `canSeat(guests, conflicts)` returns `true` if everyone can be seated while respecting those pairs, or `false` otherwise.

Independent implementations in **JavaScript**, **TypeScript**, and **PHP**.

## Demo

![Seat the guests demo](preview.png)

`index.html` shows the seating as a picture: two tables, a host who seats each guest, and a thread between every pair who cannot sit together. When a plan is impossible, the broken thread is marked with a cross and the sentence under the tables names the two guests. Type your own guests and pairs, or use the example buttons.

## The idea

Give every guest table 0 or table 1. Each conflict pair must get two different tables. This is a classic graph problem called **two-coloring** (a graph that can be colored this way is called *bipartite*).

The method:

1. Pick a guest nobody has placed yet and put them at table 0.
2. Put everyone who conflicts with them at the other table, then everyone who conflicts with those guests back at the first table, and so on (a breadth-first walk).
3. If you ever meet a guest who is already at the table you need to avoid, it is impossible: return `false`.
4. Repeat for guests who are not connected to anyone you have placed yet, because separate groups do not affect each other.

Why three guests who all conflict with each other fail: Ang at table 0 forces Ben to table 1, Ben forces Cam to table 0, but Cam also conflicts with Ang at table 0. Any group of conflicts that goes around in a circle with an **odd** number of guests fails the same way.

| Term      | Meaning                                                               |
|-----------|-----------------------------------------------------------------------|
| Guest     | A name from the list. Duplicate names count as one guest.             |
| Conflict  | A pair of guests who cannot share a table. Order inside it is free.   |
| Odd cycle | Conflicts that loop back through an odd number of guests. Always fails. |

## Files

```
canSeat.js          JavaScript (CommonJS by default, ES module note included)
canSeat.ts          TypeScript
canSeat.php         PHP
index.html          Interactive demo (single file, no build step)
preview.png    Screenshot used by this README
```

## Examples

```
canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Ben", "Cam"]])
> true      Ang and Cam at one table, Ben at the other

canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Ben", "Cam"], ["Cam", "Ang"]])
> false     a loop of three guests cannot be split into two tables

canSeat(["Ang", "Ben", "Cam"], [])
> true      no conflicts, anyone can sit anywhere
```

## JavaScript

**File:** `canSeat.js`

```javascript
function canSeat(guests, conflicts) {
  const known = new Set(guests);
  const enemies = new Map();

  for (const guest of known) {
    enemies.set(guest, []);
  }

  for (const [a, b] of conflicts) {
    if (!known.has(a) || !known.has(b)) {
      continue;
    }
    if (a === b) {
      return false;
    }
    enemies.get(a).push(b);
    enemies.get(b).push(a);
  }

  const table = new Map();

  for (const start of known) {
    if (table.has(start)) {
      continue;
    }

    table.set(start, 0);
    const queue = [start];

    for (let head = 0; head < queue.length; head++) {
      const guest = queue[head];
      const other = 1 - table.get(guest);

      for (const enemy of enemies.get(guest)) {
        if (!table.has(enemy)) {
          table.set(enemy, other);
          queue.push(enemy);
        } else if (table.get(enemy) !== other) {
          return false;
        }
      }
    }
  }

  return true;
}

module.exports = canSeat; // remove this line if not using CommonJS / Node
```

### Usage

**CommonJS / Node.js (default in this repo):**

```javascript
const canSeat = require("./canSeat");

canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Ben", "Cam"]]); // true
```

## TypeScript

**File:** `canSeat.ts`

```typescript
function canSeat(
  guests: readonly string[],
  conflicts: ReadonlyArray<readonly [string, string]>,
): boolean {
  const known = new Set<string>(guests);
  const enemies = new Map<string, string[]>();

  for (const guest of known) {
    enemies.set(guest, []);
  }

  for (const [a, b] of conflicts) {
    if (!known.has(a) || !known.has(b)) {
      continue;
    }
    if (a === b) {
      return false;
    }
    enemies.get(a)!.push(b);
    enemies.get(b)!.push(a);
  }

  const table = new Map<string, number>();

  for (const start of known) {
    if (table.has(start)) {
      continue;
    }

    table.set(start, 0);
    const queue: string[] = [start];

    for (let head = 0; head < queue.length; head++) {
      const guest = queue[head];
      const other = 1 - table.get(guest)!;

      for (const enemy of enemies.get(guest)!) {
        if (!table.has(enemy)) {
          table.set(enemy, other);
          queue.push(enemy);
        } else if (table.get(enemy) !== other) {
          return false;
        }
      }
    }
  }

  return true;
}

export default canSeat; // remove this line if not using ES modules

```

### Usage

TypeScript compiles to CommonJS or ES Modules depending on the `"module"` setting in your `tsconfig.json`. The source (`export default`) works for both, since `tsc` rewrites the output.

**If targeting ES Modules** (`"module": "esnext"`, `"es2020"`, etc.):

```typescript
import canSeat from "./canSeat";

canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Cam", "Ang"], ["Ben", "Cam"]]); // false
```

## PHP

**File:** `canSeat.php`

```php
<?php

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
```

### Usage

```php
<?php
require_once 'canSeat.php';

var_dump(canSeat(['Ang', 'Ben', 'Cam'], [['Ang', 'Ben'], ['Ben', 'Cam']])); // bool(true)
```

## Notes

- Time is `O(G + P)` for `G` guests and `P` pairs. Extra space is `O(G + P)`.
- A loop is used instead of recursion, so a guest list of hundreds of thousands of people works without a stack overflow (tested with 200,000 guests in a single chain).
- A pair that mentions someone who is not on the guest list is ignored, since that person is not being seated.
- A pair of a guest with themselves (`["Ang", "Ang"]`) can never be satisfied, so the result is `false`.
- Order inside a pair does not matter, and repeating a pair changes nothing.
- An empty guest list returns `true`.
- Names are compared exactly, so `"ang"` and `"Ang"` are different guests. Unicode names (Arabic, accents, emoji) work.
- Pairs are expected to hold exactly two names. This is not validated.
- All three implementations are dependency-free.

## License

MIT
