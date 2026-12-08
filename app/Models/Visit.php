<?php

namespace App\Models;

use Database\Factories\VisitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visit_date', 'visitor_hash', 'ip_address', 'device', 'os', 'browser', 'referrer', 'referrer_host', 'language', 'user_agent'])]
class Visit extends Model
{
    /** @use HasFactory<VisitFactory> */
    use HasFactory;

    /** Timezone that defines when a visiting day starts and ends. */
    public const TIMEZONE = 'Asia/Jakarta';

    /** Visits older than this are deleted. */
    public const RETENTION_MONTHS = 12;
}
