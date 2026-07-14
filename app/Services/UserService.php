<?php

namespace App\Services;

use App\Models\User;
use App\Models\Store;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Class UserService
 * @package App\Services
 *
 * Handles user authentication preparation, registration, profile updates, and store updates.
 */
class UserService
{
    /**
     * Register a new user (buyer or seller).
     * If the user is a seller, a default store profile is automatically created.
     *
     * @param array $data Input data validated from the registration form.
     * @return User The newly created User model.
     * @throws \Throwable If database insert fails.
     */
    public function register(array $data): User
    {
        // Execute inside transaction to ensure both user and store are created successfully, or none.
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            // When user registers as a seller, they need an initial empty storefront profile.
            if ($user->role === 'penjual') {
                Store::create([
                    'user_id' => $user->id,
                    'name' => 'Toko ' . $user->name,
                    'slug' => Str::slug('Toko ' . $user->name) . '-' . time(),
                    'description' => 'Profil toko baru belum dikonfigurasi.',
                    'operational_hours' => [
                        'senin' => '08:00 - 17:00',
                        'selasa' => '08:00 - 17:00',
                        'rabu' => '08:00 - 17:00',
                        'kamis' => '08:00 - 17:00',
                        'jumat' => '08:00 - 17:00',
                        'sabtu' => '08:00 - 12:00',
                        'minggu' => 'Tutup'
                    ],
                    'shipping_area' => 'Wilayah lokal'
                ]);
            }

            return $user;
        });
    }

    /**
     * Update seller's store profile details.
     *
     * @param Store $store The store model being updated.
     * @param array $data Input data for store details.
     * @param \Illuminate\Http\UploadedFile|null $logoFile Uploaded store logo.
     * @param \Illuminate\Http\UploadedFile|null $bannerFile Uploaded store banner.
     * @return Store The updated Store model.
     * @throws \Throwable If database update fails.
     */
    public function updateStoreSettings(Store $store, array $data, $logoFile = null, $bannerFile = null): Store
    {
        return DB::transaction(function () use ($store, $data, $logoFile, $bannerFile) {
            $updateData = [
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'shipping_area' => $data['shipping_area'] ?? null,
                'operational_hours' => $data['hours'] ?? null,
            ];

            // If a new logo is provided, store it and overwrite the path in database.
            if ($logoFile) {
                $logoPath = $logoFile->store('stores/logos', 'public');
                $updateData['logo'] = $logoPath;
            }

            // Same handling for banners.
            if ($bannerFile) {
                $bannerPath = $bannerFile->store('stores/banners', 'public');
                $updateData['banner'] = $bannerPath;
            }

            $store->update($updateData);
            return $store;
        });
    }
}
