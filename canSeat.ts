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
 * - Guests are identified by their exact name. Duplicate names in `guests`
 *   are treated as one guest.
 * - A pair that mentions someone who is not in `guests` is ignored, because
 *   that person is not being seated.
 * - A pair of a guest with themselves can never be satisfied, so the answer
 *   is `false`.
 * - Pairs are unordered: ["Ang", "Ben"] and ["Ben", "Ang"] mean the same.
 *
 * Time: O(G + P) for G guests and P pairs. It uses a loop instead of
 * recursion, so very large guest lists cannot overflow the call stack.
 *
 * @param guests - Everyone who needs a seat.
 * @param conflicts - Pairs of guests who cannot sit at the same table.
 * @returns True if two tables are enough, false otherwise.
 *
 * @example
 * ```ts
 * canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Ben", "Cam"]]);  // true
 * canSeat(["Ang", "Ben", "Cam"], [["Ang", "Ben"], ["Ben", "Cam"], ["Cam", "Ang"]]);  // false
 * canSeat(["Ang", "Ben", "Cam"], []);  // true
 * ```
 */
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

