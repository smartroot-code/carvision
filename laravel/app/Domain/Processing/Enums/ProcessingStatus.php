<?php
namespace App\Domain\Processing\Enums;

enum ProcessingStatus: string
{
    case Pending = 'pending';
    case Acquiring = 'acquiring';
    case Preparing = 'preparing';
    case Queued = 'queued';
    case Processing = 'processing';
    case Validating = 'validating';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
}
