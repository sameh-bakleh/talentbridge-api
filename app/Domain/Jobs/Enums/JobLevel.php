<?php

namespace App\Domain\Jobs\Enums;

enum JobLevel: string
{
    case Junior = 'junior';
    case Mid = 'mid';
    case Senior = 'senior';
    case Lead = 'lead';
    case Principal = 'principal';
}
