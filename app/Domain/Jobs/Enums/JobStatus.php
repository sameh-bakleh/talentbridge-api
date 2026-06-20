<?php

namespace App\Domain\Jobs\Enums;

enum JobStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Rejected = 'rejected';
    case Unpublished = 'unpublished';
}
