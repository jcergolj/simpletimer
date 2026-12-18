<?php

namespace App\Models;

use App\ValueObjects\DateTimeFormatter;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/**
 * @property Money|null $hourlyRate
 * @property DateTimeFormatter $preferences
 * @property string $account_uuid
 * @property string|null $retainer_timezone
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user): void {
            $user->account_uuid ??= (string) Str::uuid();
        });
    }

    protected $hidden = [
        'password',
        'remember_token',
        'password_reset_token',
    ];

    public function initials(): string
    {
        return Str::of($this->username)->substr(0, 2)->upper();
    }

    public function retainerTimezone(): string
    {
        return $this->retainer_timezone ?? config()->string('app.timezone');
    }

    public function getAuthIdentifierName(): string
    {
        return 'account_uuid';
    }

    public function getAuthIdentifier(): mixed
    {
        return $this->attributes['account_uuid'] ?? $this->attributes['id'];
    }

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function hourlyRate(): Attribute
    {
        return Attribute::make(
            get: function (): ?Money {
                if (isset($this->attributes['hourly_rate'])) {
                    return Money::from(json_decode((string) $this->attributes['hourly_rate'], true));
                }

                return null;
            },
            set: function (mixed $value): ?string {
                if ($value instanceof Money) {
                    return json_encode($value->toArray());
                }

                return null;
            }
        )->withoutObjectCaching();
    }

    protected function preferences(): Attribute
    {
        return Attribute::make(
            get: fn (): DateTimeFormatter => DateTimeFormatter::from([
                'date_format' => $this->attributes['date_format'] ?? null,
                'time_format' => $this->attributes['time_format'] ?? null,
            ])
        );
    }
}
