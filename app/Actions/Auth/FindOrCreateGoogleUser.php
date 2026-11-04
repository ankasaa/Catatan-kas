<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use RuntimeException;

class FindOrCreateGoogleUser
{
    /**
     * Kategori bawaan sesuai BUSINESS-RULES K-01.
     *
     * @var list<string>
     */
    private const DEFAULT_CATEGORIES = [
        'Makan',
        'Transport',
        'Belanja',
        'Tagihan',
        'Lainnya',
    ];

    /**
     * Find the user matching the Google account, or create a new one.
     */
    public function handle(SocialiteUser $googleUser): User
    {
        $googleId = $googleUser->getId();
        $email = $googleUser->getEmail();

        $user = User::query()->where('google_id', $googleId)->first();

        if ($user === null && $email !== null) {
            $user = User::query()->where('email', $email)->first();

            if ($user !== null && ! $this->hasVerifiedEmail($googleUser)) {
                throw new RuntimeException('Email Google belum terverifikasi.');
            }
        }

        if ($user !== null) {
            $attributes = [
                'google_id' => $googleId,
                'avatar_url' => $googleUser->getAvatar(),
            ];

            if ($this->hasVerifiedEmail($googleUser)) {
                $attributes['email_verified_at'] = $user->email_verified_at ?? now();
            }

            $user->forceFill($attributes)->save();

            return $user;
        }

        if ($email === null) {
            throw new RuntimeException('Akun Google tidak mengirimkan alamat email.');
        }

        return DB::transaction(function () use ($googleUser, $googleId, $email): User {
            $user = new User([
                'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? $email,
                'email' => $email,
                'google_id' => $googleId,
                'avatar_url' => $googleUser->getAvatar(),
                'timezone' => config('app.timezone'),
            ]);

            $user->email_verified_at = $this->hasVerifiedEmail($googleUser)
                ? now()
                : null;
            $user->save();

            foreach (self::DEFAULT_CATEGORIES as $index => $name) {
                $user->categories()->create([
                    'name' => $name,
                    'sort_order' => $index + 1,
                ]);
            }

            return $user;
        });
    }

    /**
     * Determine whether Google reports the account email as verified.
     */
    private function hasVerifiedEmail(SocialiteUser $googleUser): bool
    {
        return $googleUser instanceof AbstractUser
            && (bool) ($googleUser->getRaw()['verified_email'] ?? false);
    }
}
