<?php

namespace App\Support;

/**
 * 2D floor plan of the building, based on the owner's hand-drawn sketch
 * (rooms 1–8 on the ground floor, 9–17 on the 2nd, 18–26 on the 3rd).
 *
 * Each spot on the plan is a `plan_slot`; the slot key is the room number
 * from the sketch. Coordinates are in a 1000 × 360 SVG viewBox.
 *
 * room:    slot => [x, y, w, h, door side (top|bottom|left|right), door at 'start'|'end' of that side]
 * walk:    light walkway areas [x, y, w, h]
 * stairs:  [x, y, w, h, label]
 * spaces:  fixed non-rental areas [x, y, w, h, label, door side?, 'start'|'end'?]
 * outline: outer wall as an SVG path
 * arrows:  walkway direction [x1, y1, x2, y2]
 * gate:    [x, y, w, h] (ground floor only)
 *
 * Layout follows the sketch turned so its "1st/2nd/3rd Floor" text reads upright.
 */
class FloorPlan
{
    private const PLANS = [
        // ------------------------------------------------------------ Ground floor
        // Gate (top-left) → top walkway → rooms 5–8 (top row) / 1–4 (bottom row) → lobby.
        1 => [
            'rooms' => [
                '5' => [50, 130, 180, 82, 'top'],
                '6' => [230, 130, 180, 82, 'top'],
                '7' => [410, 130, 180, 82, 'top'],
                '8' => [590, 130, 180, 82, 'top'],
                '1' => [50, 212, 180, 83, 'bottom'],
                '2' => [230, 212, 180, 83, 'bottom'],
                '3' => [410, 212, 180, 83, 'bottom'],
                '4' => [590, 212, 180, 83, 'bottom'],
            ],
            'walk' => [[20, 90, 750, 40], [20, 295, 750, 40]],
            'stairs' => [[22, 214, 26, 79, '']],
            'spaces' => [[770, 90, 190, 245, 'LOBBY', 'bottom', 'end'], [790, 10, 170, 80, 'OWNER', 'bottom', 'start']],
            'outline' => 'M20 90 H790 V10 H960 V335 H20 Z',
            'arrows' => [[40, 110, 750, 110], [40, 315, 750, 315]],
            'gate' => [16, 92, 8, 36],
        ],
        // ------------------------------------------------------------ 2nd floor
        // Top row 12–14, bottom row 9–11, stairs up to 3F, corridor, 16 / 15, room 17 above.
        2 => [
            'rooms' => [
                '12' => [40, 130, 160, 80, 'top'],
                '13' => [200, 130, 160, 80, 'top'],
                '14' => [360, 130, 160, 80, 'top'],
                '9' => [40, 210, 160, 80, 'bottom'],
                '10' => [200, 210, 160, 80, 'bottom'],
                '11' => [360, 210, 160, 80, 'bottom'],
                '16' => [650, 130, 290, 80, 'top'],
                '15' => [650, 210, 290, 80, 'left', 'end'],
                '17' => [700, 10, 240, 80, 'bottom', 'end'],
            ],
            'walk' => [[40, 90, 900, 40], [40, 290, 900, 40], [580, 130, 70, 160]],
            'stairs' => [[522, 132, 56, 156, 'UP TO 3F'], [42, 332, 120, 24, '']],
            'spaces' => [],
            'outline' => 'M40 90 H700 V10 H940 V330 H40 Z',
            'arrows' => [[920, 110, 60, 110], [60, 310, 920, 310], [615, 280, 615, 140]],
        ],
        // ------------------------------------------------------------ 3rd floor
        // Top row 21–23, bottom row 18–20, stairs + corridor, right block 26 / 25 / 24.
        3 => [
            'rooms' => [
                '21' => [20, 125, 180, 80, 'top'],
                '22' => [200, 125, 240, 80, 'top'],
                '23' => [440, 125, 230, 80, 'top'],
                '18' => [20, 205, 180, 85, 'bottom'],
                '19' => [200, 205, 240, 85, 'bottom'],
                '20' => [440, 205, 230, 85, 'bottom'],
                '26' => [775, 10, 140, 48, 'right'],
                '25' => [775, 58, 140, 40, 'bottom'],
                '24' => [775, 127, 140, 163, 'left', 'end'],
            ],
            'walk' => [[20, 90, 755, 35], [670, 90, 105, 200], [775, 98, 140, 29], [20, 290, 925, 40], [915, 10, 30, 280]],
            'stairs' => [[673, 130, 40, 75, ''], [22, 332, 130, 24, '']],
            'spaces' => [],
            'outline' => 'M20 90 H775 V10 H945 V330 H20 Z',
            'arrows' => [[760, 107, 40, 107], [40, 310, 900, 310], [745, 280, 745, 110], [930, 320, 930, 20]],
        ],
    ];

    public static function hasPlan(int $floor): bool
    {
        return isset(self::PLANS[$floor]);
    }

    /** Full drawing data for one floor (see class doc), or null. */
    public static function plan(int $floor): ?array
    {
        return self::PLANS[$floor] ?? null;
    }

    /** @return array<string, array{0:int,1:int,2:int,3:int,4:string}> slot => [x, y, w, h, door] */
    public static function slots(int $floor): array
    {
        return self::PLANS[$floor]['rooms'] ?? [];
    }

    /** @return array<string, string> slot => human label, for the owner's room form */
    public static function slotOptions(int $floor): array
    {
        return collect(self::slots($floor))->keys()
            ->sortBy(fn ($slot) => (int) $slot)
            ->mapWithKeys(fn ($slot) => [$slot => self::label((string) $slot)])
            ->all();
    }

    /** @return array<int, array<string, string>> floor => slot options, for every floor that has a plan */
    public static function allSlotOptions(): array
    {
        return collect(array_keys(self::PLANS))->mapWithKeys(fn ($f) => [$f => self::slotOptions($f)])->all();
    }

    public static function label(?string $slot): ?string
    {
        return $slot === null || $slot === '' ? null : 'Room '.$slot.' spot (from the sketch)';
    }
}
