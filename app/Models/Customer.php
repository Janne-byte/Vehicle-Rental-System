<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory;

    /** ID and licence images are private: served only through CustomerDocumentController. */
    public const DOCUMENT_DISK = 'local';

    /**
     * verification_status, verified_by, verified_at and rejection_reason are left out on
     * purpose: only the staff verification flow (VerifyCustomer) may set them.
     */
    protected $fillable = [
        'user_id',
        'national_id_number',
        'date_of_birth',
        'address',
        'licence_number',
        'licence_class',
        'licence_expiry',
        'licence_image',
        'id_image',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date:Y-m-d',
            'licence_expiry' => 'date:Y-m-d',
            'verification_status' => VerificationStatus::class,
            'verified_at' => 'datetime',
        ];
    }

    public function isVerified(): bool
    {
        return $this->verification_status === VerificationStatus::Verified;
    }

    public function hasValidLicence(): bool
    {
        return $this->licence_expiry !== null && $this->licence_expiry->endOfDay()->isFuture();
    }

    public function hasLicence(): bool
    {
        return $this->licence_number !== null && $this->licence_class !== null;
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<User, $this> */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
