<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\QueueTicket;
use App\Services\QueueTicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffQueueController extends Controller
{
    public function dashboard(Request $request): View
    {
        QueueTicket::pruneExpired();

        $clinicId = $request->integer('clinic_id') ?: null;
        $baseQuery = QueueTicket::query()
            ->notExpired()
            ->whereDate('visit_date', today());

        if ($clinicId) {
            $baseQuery->where('clinic_id', $clinicId);
        }

        $search = trim((string) $request->query('q', ''));
        $ticketQuery = (clone $baseQuery)->with('clinic');
        if ($search !== '') {
            $ticketQuery->where('ticket_code', 'like', '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%');
        }

        $status = $request->query('status');
        if (\in_array($status, [
            QueueTicket::STATUS_WAITING,
            QueueTicket::STATUS_CALLED,
            QueueTicket::STATUS_COMPLETED,
            QueueTicket::STATUS_SKIPPED,
        ], true)) {
            $ticketQuery->where('status', $status);
        }

        $tickets = $ticketQuery
            ->orderByRaw("CASE WHEN status = 'called' THEN 0 WHEN status = 'waiting' THEN 1 ELSE 2 END")
            ->orderBy('queue_number')
            ->paginate(12)
            ->withQueryString();

        $stats = [];
        foreach ([
            'waiting' => QueueTicket::STATUS_WAITING,
            'called' => QueueTicket::STATUS_CALLED,
            'completed' => QueueTicket::STATUS_COMPLETED,
            'skipped' => QueueTicket::STATUS_SKIPPED,
        ] as $key => $value) {
            $stats[$key] = (clone $baseQuery)->where('status', $value)->count();
        }

        return view('staff.dashboard', [
            'clinics' => Clinic::query()->orderBy('name')->get(),
            'tickets' => $tickets,
            'stats' => $stats,
            'selectedClinic' => $clinicId,
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    public function showWalkIn(): View
    {
        return view('staff.walk-in', [
            'clinics' => Clinic::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function search(Request $request): View
    {
        QueueTicket::pruneExpired();

        $search = trim((string) $request->query('q', ''));
        $tickets = null;

        if ($search !== '') {
            $tickets = QueueTicket::query()
                ->notExpired()
                ->whereDate('visit_date', today())
                ->with('clinic')
                ->where(function ($query) use ($search): void {
                    $query->where('ticket_code', 'like', '%'.str_replace(['%', '_'], ['\\%', '\\_'], strtoupper($search)).'%');
                    if (ctype_digit($search)) {
                        $query->orWhere('queue_number', (int) $search);
                    }
                })
                ->orderBy('queue_number')
                ->paginate(12)
                ->withQueryString();
        }

        return view('staff.search', compact('tickets', 'search'));
    }

    public function report(): View
    {
        QueueTicket::pruneExpired();

        $todayTickets = fn ($query) => $query
            ->notExpired()
            ->whereDate('visit_date', today());

        $clinics = Clinic::query()
            ->withCount([
                'tickets as waiting_count' => fn ($query) => $todayTickets($query)->where('status', QueueTicket::STATUS_WAITING),
                'tickets as called_count' => fn ($query) => $todayTickets($query)->where('status', QueueTicket::STATUS_CALLED),
                'tickets as completed_count' => fn ($query) => $todayTickets($query)->where('status', QueueTicket::STATUS_COMPLETED),
                'tickets as skipped_count' => fn ($query) => $todayTickets($query)->where('status', QueueTicket::STATUS_SKIPPED),
            ])
            ->orderBy('name')
            ->get();

        $stats = [
            'waiting' => $clinics->sum('waiting_count'),
            'called' => $clinics->sum('called_count'),
            'completed' => $clinics->sum('completed_count'),
            'skipped' => $clinics->sum('skipped_count'),
        ];
        $stats['total'] = array_sum($stats);

        return view('staff.report', compact('clinics', 'stats'));
    }

    public function callNext(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'clinic_id' => ['required', 'integer', 'exists:clinics,id'],
            'counter' => ['nullable', 'string', 'max:40'],
        ]);

        $ticket = DB::transaction(function () use ($validated): ?QueueTicket {
            $clinic = Clinic::query()->whereKey($validated['clinic_id'])->lockForUpdate()->firstOrFail();
            if (! $clinic->is_active) {
                return null;
            }

            $ticket = QueueTicket::query()
                ->notExpired()
                ->whereDate('visit_date', today())
                ->where('clinic_id', $clinic->id)
                ->where('status', QueueTicket::STATUS_WAITING)
                ->orderBy('queue_number')
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return null;
            }

            $ticket->update([
                'status' => QueueTicket::STATUS_CALLED,
                'counter' => trim($validated['counter'] ?? '') ?: 'Loket 1',
                'called_at' => now(),
            ]);

            return $ticket;
        });

        if (! $ticket) {
            return back()->with('notice', 'Belum ada pasien yang menunggu di poli tersebut.');
        }

        return back()->with('success', "Nomor {$ticket->ticket_code} berhasil dipanggil.");
    }

    public function registerWalkIn(Request $request, QueueTicketService $queueTickets): RedirectResponse
    {
        $validated = $request->validate([
            'clinic_id' => ['required', 'integer', 'exists:clinics,id'],
            'patient_name' => ['required', 'string', 'max:120'],
            'patient_phone' => ['required', 'string', 'min:10', 'max:24', 'regex:/^[0-9+\s().-]+$/'],
        ]);

        $ticket = $queueTickets->create(
            (int) $validated['clinic_id'],
            $validated['patient_name'],
            $validated['patient_phone'],
        );

        return back()->with('success', "Pasien walk-in mendapat nomor {$ticket->ticket_code}.");
    }

    public function call(QueueTicket $ticket): RedirectResponse
    {
        $this->ensureCurrent($ticket);
        if ($ticket->status !== QueueTicket::STATUS_WAITING) {
            return back()->with('notice', 'Hanya antrian yang menunggu dapat dipanggil.');
        }

        $ticket->update([
            'status' => QueueTicket::STATUS_CALLED,
            'counter' => 'Loket 1',
            'called_at' => now(),
        ]);

        return back()->with('success', "Nomor {$ticket->ticket_code} berhasil dipanggil.");
    }

    public function recall(QueueTicket $ticket): RedirectResponse
    {
        $this->ensureCurrent($ticket);
        if ($ticket->status !== QueueTicket::STATUS_CALLED) {
            return back()->with('notice', 'Panggil ulang hanya tersedia untuk antrian yang sedang dipanggil.');
        }

        $ticket->update(['called_at' => now()]);

        return back()->with('success', "Nomor {$ticket->ticket_code} dipanggil ulang.");
    }

    public function skip(QueueTicket $ticket): RedirectResponse
    {
        $this->ensureCurrent($ticket);
        if (! \in_array($ticket->status, [QueueTicket::STATUS_WAITING, QueueTicket::STATUS_CALLED], true)) {
            return back()->with('notice', 'Status antrian ini tidak dapat dilewati.');
        }

        $ticket->update(['status' => QueueTicket::STATUS_SKIPPED]);

        return back()->with('success', "Nomor {$ticket->ticket_code} dilewati.");
    }

    public function complete(QueueTicket $ticket): RedirectResponse
    {
        $this->ensureCurrent($ticket);
        if ($ticket->status !== QueueTicket::STATUS_CALLED) {
            return back()->with('notice', 'Selesaikan hanya antrian yang sedang dipanggil.');
        }

        $ticket->update([
            'status' => QueueTicket::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        return back()->with('success', "Layanan untuk {$ticket->ticket_code} selesai.");
    }

    private function ensureCurrent(QueueTicket $ticket): void
    {
        abort_unless($ticket->created_at && $ticket->created_at->gte(now()->subHours(24)), 404);
    }
}
