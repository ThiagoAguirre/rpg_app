<?php
declare(strict_types=1);

namespace App\View;

/**
 * SVG paths (24x24 viewBox) used on the "Traveler's passport" pages.
 */
final class AuthIcons
{
    /**
     * One emblem per traveler class (see UsersTable::TRAVELER_CLASSES).
     *
     * @var array<string, string>
     */
    public const CLASSES = [
        'wanderer' => 'M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3z',
        'scholar' => 'M4 5h7a2 2 0 0 1 2 2v13a2 2 0 0 0-2-2H4zM20 5h-7a2 2 0 0 0-2 2v13a2 2 0 0 1 2-2h7z',
        'master' => 'M12 2l9 5v10l-9 5-9-5V7zM12 2v20M3 7l9 5 9-5',
    ];

    public const PIN = 'M12 21s-7-6.3-7-12a7 7 0 0 1 14 0c0 5.7-7 12-7 12zM12 11.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z';

    public const COMPASS = 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM15.5 8.5l-2 5-5 2 2-5z';

    public const KEY = 'M15 3a5 5 0 1 1-4.6 7L3 17.4V21h3.6v-2.4H9v-2.4h2.4l1.6-1.6A5 5 0 0 1 15 3zM16.5 6.5h.01';
}
