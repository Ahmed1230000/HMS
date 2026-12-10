<?php

namespace App\Domains\Employee\Services\Employee;

use App\Models\User;
use Illuminate\Support\Str;

class EmployeeDataGenerator
{
    public function generateEmployeeNumber(int $userId): string
    {
        return 'EMP' . '-' . $userId;
    }

    public function generateEmail(string $name): string
    {
        $userName = Str::slug($name, '.');

        do {
            $randomNumber = random_int(100000, 999999);

            $email = $userName . $randomNumber . '@hospital.com';
        } while (User::where('email', $email)->exists());

        return $email;
    }
    public function generatePassword(): string
    {
        return 'password';
    }
}
