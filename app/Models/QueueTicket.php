<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $clinic_id
 * @property int $queue_number
 * @property string $ticket_code
 * @property string $patient_name
 * @property string $patient_phone
 * @property string $patient_phone_hash
 * @property string $status
 * @property string|null $counter
 * @property \Illuminate\Support\Carbon $created_at
 * @property Clinic $clinic
 *
 * @method static Builder|QueueTicket notExpired()
 */
class QueueTicket extends Model
{
    use HasFactory;

    public const STATUS_WAITING = 'waiting';

    public const STATUS_CALLED = 'called';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_SKIPPED = 'skipped';

    protected $fillable = [
        'clinic_id',
        'visit_date',
        'queue_number',
        'ticket_code',
        'patient_name',
        'patient_phone',
        'patient_phone_hash',
        'status',
        'counter',
        'called_at',
        'completed_at',
    ];

    protected $casts = [
        'patient_name' => 'encrypted',
        'patient_phone' => 'encrypted',
        'visit_date' => 'date',
        'called_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where('created_at', '>=', now()->subHours(24));
    }

    public static function pruneExpired(): int
    {
        return static::where('created_at', '<', now()->subHours(24))->delete();
    }
}
