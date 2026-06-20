<?php

namespace App\Domain\Applications\Enums;

enum ApplicationStatus: string
{
    case Submitted = 'submitted';
    case Reviewed = 'reviewed';
    case Rejected = 'rejected';
    case Accepted = 'accepted';
}
