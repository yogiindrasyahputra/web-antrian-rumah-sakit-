<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $queue_prefix
 * @property string|null $description
 * @property int $service_minutes
 * @property bool $is_active
 */
class Clinic extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'queue_prefix',
        'description',
        'service_minutes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'service_minutes' => 'integer',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(QueueTicket::class);
    }
}
