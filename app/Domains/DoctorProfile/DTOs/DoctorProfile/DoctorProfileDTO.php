<?php

namespace App\Domains\DoctorProfile\DTOs\DoctorProfile;

class DoctorProfileDTO
{
    public function __construct(
        public readonly string $license_number,
        public readonly string $specialization,
        public readonly ?string $bio,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            license_number: $data['license_number'],
            specialization: $data['specialization'],
            bio: $data['bio'] ?? null,
        );
    }
}
