<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Moussa Diallo',    'email' => 'moussa.diallo@kasafrik.sn',    'phone' => '+221771234501', 'role' => 'admin'],
            ['name' => 'Fatou Sow',        'email' => 'fatou.sow@kasafrik.sn',        'phone' => '+221771234502', 'role' => 'owner'],
            ['name' => 'Ibrahima Ba',      'email' => 'ibrahima.ba@kasafrik.sn',      'phone' => '+221771234503', 'role' => 'owner'],
            ['name' => 'Aminata Fall',     'email' => 'aminata.fall@kasafrik.sn',     'phone' => '+221771234504', 'role' => 'client'],
            ['name' => 'Ousmane Ndiaye',   'email' => 'ousmane.ndiaye@kasafrik.sn',   'phone' => '+221771234505', 'role' => 'owner'],
            ['name' => 'Mariama Camara',   'email' => 'mariama.camara@kasafrik.sn',   'phone' => '+221771234506', 'role' => 'client'],
            ['name' => 'Abdoulaye Diop',   'email' => 'abdoulaye.diop@kasafrik.sn',   'phone' => '+221771234507', 'role' => 'owner'],
            ['name' => 'Rokhaya Mbaye',    'email' => 'rokhaya.mbaye@kasafrik.sn',    'phone' => '+221771234508', 'role' => 'organizer'],
            ['name' => 'Cheikh Touré',     'email' => 'cheikh.toure@kasafrik.sn',     'phone' => '+221771234509', 'role' => 'organizer'],
            ['name' => 'Awa Sarr',         'email' => 'awa.sarr@kasafrik.sn',         'phone' => '+221771234510', 'role' => 'client'],
            ['name' => 'Mamadou Koné',     'email' => 'mamadou.kone@kasafrik.sn',     'phone' => '+221771234511', 'role' => 'owner'],
            ['name' => 'Ndéye Gueye',      'email' => 'ndeye.gueye@kasafrik.sn',      'phone' => '+221771234512', 'role' => 'client'],
            ['name' => 'Pape Faye',        'email' => 'pape.faye@kasafrik.sn',        'phone' => '+221771234513', 'role' => 'owner'],
            ['name' => 'Sokhna Diouf',     'email' => 'sokhna.diouf@kasafrik.sn',     'phone' => '+221771234514', 'role' => 'client'],
            ['name' => 'Lamine Sy',        'email' => 'lamine.sy@kasafrik.sn',        'phone' => '+221771234515', 'role' => 'organizer'],
            ['name' => 'Aissatou Baldé',   'email' => 'aissatou.balde@kasafrik.sn',   'phone' => '+221771234516', 'role' => 'client'],
            ['name' => 'Modou Thiam',      'email' => 'modou.thiam@kasafrik.sn',      'phone' => '+221771234517', 'role' => 'owner'],
            ['name' => 'Khady Cissé',      'email' => 'khady.cisse@kasafrik.sn',      'phone' => '+221771234518', 'role' => 'client'],
            ['name' => 'Serigne Mboup',    'email' => 'serigne.mboup@kasafrik.sn',    'phone' => '+221771234519', 'role' => 'owner'],
            ['name' => 'Coumba Traoré',    'email' => 'coumba.traore@kasafrik.sn',    'phone' => '+221771234520', 'role' => 'visitor'],
        ];

        foreach ($users as $userData) {
            User::create(array_merge($userData, [
                'password'    => Hash::make('password123'),
                'is_verified' => true,
                'is_active'   => true,
            ]));
        }
    }
}
