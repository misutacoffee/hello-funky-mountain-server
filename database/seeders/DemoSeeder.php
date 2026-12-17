<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contract;
use App\Models\ContractUser;
use App\Models\Equipment;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\ManufacturerModel;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Rental;
use App\Models\RentalEquipment;
use App\Models\RentalInvoice;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DEMO USER
        $invoiceIndex = 1;
        $role = Role::where('name', 'user')->firstOrFail();
        $demoUser = User::create([
            'name' => config('app.demo_user_name', 'Demo User'),
            'email' => config('app.demo_user_email', 'demo@hellofunkymountain.com'),
            'password' => Hash::make(config('app.demo_user_password', 'password')),
            'email_verified_at' => now(),
            'is_active' => true, 
            'is_approved' => true, 
            'uuid' => Str::uuid(), 
            'remember_token' => null,
        ]);
        $demoUser->roles()->attach($role->uuid);
        // EQUIPMENT
        $equipmentNames = [
            'Sorsha',
            'Booker', 
            'Jetson', 
            'Earl', 
            'Bobert', 
            'Dandy', 
            'Pinetree', 
            'Chipmunk', 
            'Queen', 
            'Airport', 
            'Oscar', 
            'Leslie', 
            'Sandwich', 
            'Suit', 
            'Abyss', 
            'Pearl', 
            'Hickory', 
            'Milo', 
            'Mitchelle', 
            'Roxy', 
            'Clay', 
            'Helio', 
            'Buster', 
            'Wolfe', 
        ]; 
        $usedModelUuids = [];
        foreach($equipmentNames as $name){
            $model = ManufacturerModel::whereNotIn('uuid', $usedModelUuids)->inRandomOrder()->first();
            $equipment = Equipment::create([
                'name' => $name, 
                'serial_number' => null, 
                'type' => null, 
                'description' => null, 
                'note' => null, 
                'rental_rate' => null, 
                'rental_unit' => null, 
                'status' => null, 
                'is_active' => true, 
                'user_uuid' => $demoUser->uuid, 
                'manufacturer_model_uuid' => $model->uuid, 
                'uuid' => fake()->uuid(), 
            ]);
            array_push($usedModelUuids, $equipment->uuid);
        }
        // CONTRACTS
        $contractNames = [
            'Wedfinity', 
            'Pixoly', 
            'Memory Lens', 
            'Focus Frame', 
            'Frolic', 
            'Eventopia', 
            'Kaleido Events', 
            'Connectique', 
            'Celebration Nexus', 
            'WonderNest', 
            'FunQuest', 
            'EchoVibe', 
            'Basswave', 
            'Bass Nest', 
            'Stream Flow', 
            'Stream Sphere', 
            'Festilink', 
            'Joy Craft', 
        ];
        foreach($contractNames as $name){
            $contract = Contract::create([
                'name' => $name, 
                'display_name' => $name, 
                'phone' => fake()->phoneNumber(), // 4/5 chance to have
                'email' => fake()->unique()->safeEmail(), 
                'primary_address' => fake()->streetAddress(), 
                'secondary_address' => null, 
                'tertiary_address' => null, 
                'city' => fake()->city(), 
                'state' => fake()->stateAbbr(), 
                'zip' => fake()->postcode(), 
                'website' => fake()->url(), 
                'description' => null, 
                'note' => null, 
                'is_active' => true, 
                'user_uuid' => $demoUser->uuid, 
                'uuid' => Str::uuid(), 
            ]);
            // RENTAL 
            for($i = 0; $i < random_int(1, 3); $i++){
                $switch = random_int(1,3);
                $a = random_int(1, 4);
                $b = $a + random_int(1, 4);
                if($switch == 1){
                    // complete
                    $startDate = now()->subDays($b);
                    $endDate = now()->subDays($a);
                    }else if($switch == 2){
                    // in progress
                    $startDate = now()->subDays($a);
                    $endDate = now()->addDays($b);
                }else{
                    // awaiting
                    $startDate = now()->addDays($a);
                    $endDate = now()->addDays($b);
                }
                $rental =Rental::create([
                    'name' => $name.' Rental #'.$i+1, 
                    'start_date' => $startDate, 
                    'end_date' => $endDate, 
                    'return_date' => $endDate, 
                    'description' => null, 
                    'is_complete' => $switch == 1 ? true : false, 
                    'contract_uuid' => $contract->uuid, 
                    'user_uuid' => $demoUser->uuid, 
                    'uuid' => Str::uuid(), 
                ]);
                // RENTAL EQUIPMENT
                $equipment = Equipment::where('user_uuid', $demoUser->uuid)->inRandomOrder()->get();
                for($j = 0; $j < random_int(1, 3); $j++){
                    $quantity = random_int(1, 3);
                    $price = random_int(100, 1000);
                    $total = round($quantity * $price, 2);
                    RentalEquipment::create([
                        'rental_uuid' => $rental->uuid, 
                        'equipment_uuid' => $equipment[$j]->uuid, 
                        'quantity' => strval($quantity), 
                        'unit' => null, 
                        'price' => strval($price),
                        'total' => strval($total), 
                        'note' => null, 
                        'uuid' => Str::uuid(), 
                    ]);
                }
                // INVOICE
                for($k = 0; $k < random_int(1, 2); $k++){
                    $amount = random_int(100, 1000);
                    $invoice = Invoice::create([
                        'title' => $name.' Invoice ID #'.$invoiceIndex, 
                        'purchase_order_number' => null, 
                        'invoice_date' => null, 
                        'sub_total' => null, 
                        'tax' => null, 
                        'total' => null, 
                        'status' => null, 
                        'due_date' => null, 
                        'paid_date' => null, 
                        'rental_uuid' => null, 
                        'contract_uuid' => $contract->uuid, 
                        'user_uuid' => $demoUser->uuid, 
                        'uuid' => Str::uuid(), 
                    ]);
                    $invoiceIndex++;
                }
            }
        }
        // CONTRACT USERS
        $role = Role::where('name', 'contract_user')->firstOrFail();
        $contractUserNames = [
            'Josephine Perkins',
            'Jasper Oliver', 
            'Taylor Mcgrath', 
            'Charlie Gray', 
            'Robin Barnes', 
            'Eden Ramsey', 
            'Marion Warner', 
            'Ronnie Erickson', 
            'Charley Sawyer', 
            'Dillon Wyatt', 
            'Evelyn Wood', 
            'Fletcher Ware', 
            'Evangeline Huerta', 
            'Nevaeh Terry', 
            'Cleo Poole', 
            'Casey Stewart', 
            'Regan Lee', 
            'Levi Fox', 
            'Regan Lee', 
            'Casey Stewart', 
            'Cleo Poole', 
            'Nevaeh Terry', 
            'Claudia Carr', 
            'Evangeline Huerta', 
            'Fletcher Ware', 
            'Evelyn Wood', 
            'Dillon Wyatt', 
            'Charley Sawyer', 
            'Dante Holt', 
            'Kieran Aguirre', 
            'Luka Lambert', 
            'Cory Middleton', 
            'Ronnie Erickson', 
            'Corey Browne', 
            'Seren Haynes', 
            'Jordan Robbins', 
        ];
        foreach($contractUserNames as $name){
            $contractUser = User::create([
                'name' => $name, 
                'email' => fake()->email(), 
                'password' => Hash::make('password'), 
                'email_verified_at' => null,
                'is_active' => true, 
                'is_approved' => true, 
                'uuid' => Str::uuid(), 
                'remember_token' => null,
            ]);
            $contractUser->roles()->attach($role->uuid);
        }
        // MESSAGES
        $messageCount = 4;
        $contractUsers = ContractUser::inRandomOrder()->limit($messageCount)->get()->toArray();
        $messages = [
            "Absolutely stellar performance! Keep up the good work!", 
            "I can't get over how smoothly that event went!", 
            "Hey, you have any 50mm lenses available next weekend?", 
            "ONE HUNDRED BILLION STAR REVIEW!!!", 
        ];
        for($i = 0; $i < $messageCount; $i++){
            $contractUser = $contractUsers[$i];
            $interval = random_int(1, 4);
            $date = now()->subDays($interval);
            Message::create([
                'title' => $messages[$i], 
                'body' => fake()->realText($maxNbChars = 200, $indexSize = 2), 
                'sent_date' => $date, 
                'read_date' => null, 
                'archived_date' => null, 
                'deleted_date' => null, 
                'sent_by_uuid' => $contractUser['uuid'], 
                'sent_to_uuid' => $demoUser->uuid, 
                'user_uuid' => $demoUser->uuid, 
                'uuid' => Str::uuid(), 
            ]);
        }
        // NOTIFICATIONS
        $notificationCount = 7;
        $notifications = [
            "A invoice is past due. Follow up?", 
            "You had a rental with a contract around this time last year.  Reach out?", 
            "Honey pies and butter bisquits!  You've unlocked a new tier! Check rewards?", 
            "Your quarter end review is ready! View highlights?", 
            "Charles Fredley Nurble sent you a funky shout out.", 
            "New funky features available right funking now!", 
            "New message from Mahlanta, Georgia.", 
            "Someone wants to partner with yewww.", 
        ];
        for($i = 0; $i < $notificationCount; $i++){
            Notification::create([
                'url' => null, 
                'title' => $notifications[$i], 
                'description' => fake()->realText($maxNbChars = 200, $indexSize = 2), // faker
                'read_date' => null, 
                'dismissed_date' => null, 
                'is_read' => false, 
                'user_uuid' => $demoUser->uuid, // this is not the correct uuid - it may be from creating contract users?
                'uuid' => Str::uuid(), 
            ]);
        }
    }

}
