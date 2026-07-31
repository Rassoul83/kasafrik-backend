<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            ['user_id' => 4,  'amount' => 75000,  'method' => 'wave',         'status' => 'success', 'provider_ref' => 'WAVE-20250101-001'],
            ['user_id' => 6,  'amount' => 10000,  'method' => 'orange_money', 'status' => 'success', 'provider_ref' => 'OM-20250102-002'],
            ['user_id' => 10, 'amount' => 15000,  'method' => 'wave',         'status' => 'success', 'provider_ref' => 'WAVE-20250103-003'],
            ['user_id' => 12, 'amount' => 50000,  'method' => 'orange_money', 'status' => 'success', 'provider_ref' => 'OM-20250104-004'],
            ['user_id' => 14, 'amount' => 8000,   'method' => 'wave',         'status' => 'success', 'provider_ref' => 'WAVE-20250105-005'],
            ['user_id' => 16, 'amount' => 25000,  'method' => 'stripe',       'status' => 'success', 'provider_ref' => 'pi_20250106_006'],
            ['user_id' => 18, 'amount' => 3000,   'method' => 'orange_money', 'status' => 'success', 'provider_ref' => 'OM-20250107-007'],
            ['user_id' => 4,  'amount' => 5000,   'method' => 'wave',         'status' => 'pending', 'provider_ref' => 'WAVE-20250108-008'],
            ['user_id' => 6,  'amount' => 150000, 'method' => 'stripe',       'status' => 'success', 'provider_ref' => 'pi_20250109_009'],
            ['user_id' => 20, 'amount' => 7500,   'method' => 'wave',         'status' => 'success', 'provider_ref' => 'WAVE-20250110-010'],
        ];

        foreach ($payments as $data) {
            $payment = Payment::create($data);

            // Associer le premier ticket_type disponible à chaque paiement
            $ticketType = TicketType::where('seats_sold', '<', \Illuminate\Support\Facades\DB::raw('total_seats'))
                ->inRandomOrder()
                ->first();

            if ($ticketType && $payment->status === 'success') {
                Ticket::create([
                    'user_id'        => $data['user_id'],
                    'ticket_type_id' => $ticketType->id,
                    'payment_id'     => $payment->id,
                    'qr_code'        => strtoupper(Str::random(12)),
                    'is_used'        => false,
                ]);

                $ticketType->increment('seats_sold');
            }
        }
    }
}
