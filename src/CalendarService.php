<?php

namespace App;

/** Extra service layer (build variant 2). */
class CalendarService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
