<?php

namespace Database\Seeders;

use App\Actions\Cart\GetCustomerCartAction;
use App\Enums\UserRole;
use App\Enums\UserState;
use App\Http\Controllers\CustomerCartController;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerCartController = new CustomerCartController(app(GetCustomerCartAction::class));

        $user = User::firstOrNew(['email' => 'lucascabjnmro2@gmail.com']);
        if (! $user->exists) {
            $user->name = 'Lucas';
            $user->last_name = 'Ricalde';
            $user->state = UserState::ACTIVE->value;
            $user->password = '12345678';
            $user->save();
        }
        if (! $user->hasRole(UserRole::CUSTOMER->value)) {
            $user->assignRole(UserRole::CUSTOMER->value);
        }
        $customerCartController->asingFirstCart($user);

        $seller1 = User::firstOrNew(['email' => 'yatarasu@gmail.com']);
        if (! $seller1->exists) {
            $seller1->name = 'Lucas';
            $seller1->last_name = 'Ricalde';
            $seller1->state = UserState::ACTIVE->value;
            $seller1->password = '12345678';
            $seller1->save();
        }
        if (! $seller1->hasRole(UserRole::SELLER->value)) {
            $seller1->assignRole(UserRole::SELLER->value);
        }

        $seller2 = User::firstOrNew(['email' => 'seller2@gmail.com']);
        if (! $seller2->exists) {
            $seller2->name = 'Pedro';
            $seller2->last_name = 'Gomez';
            $seller2->state = UserState::ACTIVE->value;
            $seller2->password = '12345678';
            $seller2->save();
        }
        if (! $seller2->hasRole(UserRole::SELLER->value)) {
            $seller2->assignRole(UserRole::SELLER->value);
        }

        if (User::role(UserRole::CUSTOMER->value)->count() < 2) {
            User::factory()->withRole(UserRole::CUSTOMER->value)->create([]);
        }

        $admin = User::firstOrNew(['email' => 'admin@gmail.com']);
        if (! $admin->exists) {
            $admin->name = 'Admin';
            $admin->last_name = 'Admin';
            $admin->state = UserState::ACTIVE->value;
            $admin->password = '12345678';
            $admin->save();
        }
        if (! $admin->hasRole(UserRole::ADMIN->value)) {
            $admin->assignRole(UserRole::ADMIN->value);
        }
    }
}
