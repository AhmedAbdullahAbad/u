<?php

declare(strict_types=1);

use App\Exceptions\LogicalException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

if (! function_exists('isAuthenticatedAdmin')) {
    function isAuthenticatedAdmin(): bool
    {
        return Auth::guard('admin-api')->check();
    }
}

if (! function_exists('getCurrentAdmin')) {
    function getCurrentAdmin(): Authenticatable
    {
        return Auth::guard('admin-api')->user();
    }
}

if (! function_exists('isAuthenticatedCustomer')) {
    function isAuthenticatedCustomer(): bool
    {
        return Auth::guard('customer')->check();
    }
}

if (! function_exists('getCurrentCustomer')) {
    function getCurrentCustomer(): Authenticatable
    {
        return Auth::guard('customer')->user();
    }
}

if (! function_exists('isAuthenticatedProvider')) {
    function isAuthenticatedProvider(): bool
    {
        return Auth::guard('provider')->check();
    }
}

if (! function_exists('getCurrentProvider')) {
    function getCurrentProvider(): Authenticatable
    {
        return Auth::guard('provider')->user();
    }
}

if (! function_exists('generateOtp')) {
    function generateOtp(): int
    {
        return random_int(1000, 9999);
    }
}

if (! function_exists('storeFile')) {
    function storeFile(UploadedFile $file, string $path): bool|string
    {
        return $file->storePublicly($path);
    }
}

if (! function_exists('getAuthenticatable')) {

    function getAuthenticatable(): ?Authenticatable
    {
        if (isAuthenticatedAdmin()) {
            return getCurrentAdmin();
        }

        if (isAuthenticatedProvider()) {
            return getCurrentProvider()->user;
        }

        if (isAuthenticatedCustomer()) {
            return getCurrentCustomer()->user;
        }

        return null;
    }
}

if (! function_exists('checkPriceLevel')) {
    function checkPriceLevel(int $price, float $max): void
    {
        if ($price % 5 === 0) {
            if ($price > $max) {
                throw new LogicalException(__('exceptions.service.price_exceeds_limit', ['max' => $max]));
            }
        } else {
            throw new LogicalException(__('exceptions.service.price_must_be_multiple_of_five'));
        }
    }
}
