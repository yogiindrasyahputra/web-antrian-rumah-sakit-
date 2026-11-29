<?php

namespace App\Services;

use App\Models\Clinic;
use App\Models\QueueTicket;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class QueueTicketService
{
    public function create(int $clinicId, string $patientName, string $rawPhone): QueueTicket
    {
        $phone = preg_replace('/\D+/', '', $rawPhone);
        if ($phone === null || \strlen($phone) < 10 || \strlen($phone) > 15) {
            throw ValidationException::withMessages([
                'patient_phone' => 'Nomor telepon harus terdiri dari 10 sampai 15 digit.',
            ]);
        }

        QueueTicket::pruneExpired();

        return DB::transaction(function () use ($clinicId, $patientName, $phone): QueueTicket {
            $clinic = Clinic::query()
                ->whereKey($clinicId)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $clinic) {
                throw ValidationException::withMessages([
                    'clinic_id' => 'Poli tidak tersedia untuk pendaftaran saat ini.',
                ]);
            }

            $visitDate = today();
            $queueNumber = (int) QueueTicket::query()
                ->where('clinic_id', $clinic->id)
                ->whereDate('visit_date', $visitDate)
                ->max('queue_number') + 1;
            $ticketCode = \sprintf('%s-%s-%03d', $clinic->queue_prefix, $visitDate->format('ymd'), $queueNumber);

            return QueueTicket::create([
                'clinic_id' => $clinic->id,
                'visit_date' => $visitDate,
                'queue_number' => $queueNumber,
                'ticket_code' => $ticketCode,
                'patient_name' => trim($patientName),
                'patient_phone' => $phone,
                'patient_phone_hash' => Hash::make($phone),
                'status' => QueueTicket::STATUS_WAITING,
            ]);
        });
    }
}
