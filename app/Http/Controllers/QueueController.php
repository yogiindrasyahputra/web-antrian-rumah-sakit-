<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\QueueTicket;
use App\Services\QueueTicketService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function index(): View
    {
        QueueTicket::pruneExpired();

        $clinics = $this->activeClinicsWithWaitingCount();

        $nowServing = QueueTicket::query()
            ->notExpired()
            ->whereDate('visit_date', today())
            ->where('status', QueueTicket::STATUS_CALLED)
            ->with('clinic')
            ->latest('called_at')
            ->limit(4)
            ->get();

        return view('welcome', compact('clinics', 'nowServing'));
    }

    public function create(Request $request): View
    {
        QueueTicket::pruneExpired();

        return view('queue.register', [
            'clinics' => Clinic::query()->where('is_active', true)->orderBy('name')->get(),
            'selectedClinic' => $request->query('clinic_id'),
        ]);
    }

    public function clinics(): View
    {
        QueueTicket::pruneExpired();

        $clinics = $this->activeClinicsWithWaitingCount();

        return view('queue.clinics', compact('clinics'));
    }

    public function estimates(): View
    {
        QueueTicket::pruneExpired();

        $clinics = $this->activeClinicsWithWaitingCount();

        return view('queue.estimates', compact('clinics'));
    }

    public function store(Request $request, QueueTicketService $queueTickets): RedirectResponse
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

        $request->session()->put('last_queue_ticket_id', $ticket->id);

        return redirect()->route('queue.ticket', $ticket->ticket_code);
    }

    public function ticket(string $ticketCode): View|RedirectResponse
    {
        $ticket = QueueTicket::query()
            ->notExpired()
            ->with('clinic')
            ->where('ticket_code', $ticketCode)
            ->firstOrFail();

        if (session('last_queue_ticket_id') !== $ticket->id) {
            return redirect()->route('queue.status.form')
                ->with('notice', 'Masukkan nomor tiket dan telepon untuk melihat status antrian.');
        }

        return view('queue.ticket', [
            'ticket' => $ticket,
            'estimatedWait' => $this->estimatedWait($ticket),
        ]);
    }

    public function statusForm(): View
    {
        return view('queue.status');
    }

    public function status(Request $request): View|RedirectResponse
    {
        QueueTicket::pruneExpired();

        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:24'],
            'patient_phone' => ['required', 'string', 'max:24', 'regex:/^[0-9+\s().-]+$/'],
        ]);

        $phone = preg_replace('/\D+/', '', $validated['patient_phone']);
        $ticket = QueueTicket::query()
            ->notExpired()
            ->with('clinic')
            ->where('ticket_code', strtoupper(trim($validated['ticket_code'])))
            ->first();

        if (! $ticket || ! Hash::check($phone, $ticket->patient_phone_hash)) {
            return back()
                ->withErrors(['lookup' => 'Nomor tiket atau telepon tidak cocok.'])
                ->withInput($request->only('ticket_code'));
        }

        return view('queue.status', [
            'ticket' => $ticket,
            'estimatedWait' => $this->estimatedWait($ticket),
        ]);
    }

    public function display(): View
    {
        QueueTicket::pruneExpired();

        return view('queue.display', $this->displaySnapshot());
    }

    public function displayUpdates(): JsonResponse
    {
        QueueTicket::pruneExpired();

        $snapshot = $this->displaySnapshot();

        return response()->json([
            'clinics' => $snapshot['clinics']->map(fn (Clinic $clinic) => [
                'name' => $clinic->name,
                'waitingCount' => $clinic->waiting_count,
            ])->values(),
            'nowServing' => $snapshot['nowServing']->map(fn (QueueTicket $ticket) => [
                'callKey' => $ticket->id.':'.($ticket->called_at?->getTimestamp() ?? $ticket->updated_at->getTimestamp()),
                'ticketCode' => $ticket->ticket_code,
                'clinicName' => $ticket->clinic->name,
                'counter' => $ticket->counter ?: 'Loket 1',
            ])->values(),
            'upNext' => $snapshot['upNext']->map(fn (QueueTicket $ticket) => [
                'ticketCode' => $ticket->ticket_code,
                'clinicName' => $ticket->clinic->name,
            ])->values(),
        ]);
    }

    private function displaySnapshot(): array
    {
        return [
            'clinics' => $this->activeClinicsWithWaitingCount(),
            'nowServing' => QueueTicket::query()
                ->notExpired()
                ->whereDate('visit_date', today())
                ->where('status', QueueTicket::STATUS_CALLED)
                ->with('clinic')
                ->latest('called_at')
                ->limit(12)
                ->get(),
            'upNext' => QueueTicket::query()
                ->notExpired()
                ->whereDate('visit_date', today())
                ->where('status', QueueTicket::STATUS_WAITING)
                ->with('clinic')
                ->orderBy('queue_number')
                ->limit(12)
                ->get(),
        ];
    }

    private function estimatedWait(QueueTicket $ticket): int
    {
        if ($ticket->status !== QueueTicket::STATUS_WAITING) {
            return 0;
        }

        $ahead = QueueTicket::query()
            ->notExpired()
            ->where('clinic_id', $ticket->clinic_id)
            ->whereDate('visit_date', $ticket->visit_date)
            ->where('status', QueueTicket::STATUS_WAITING)
            ->where('queue_number', '<', $ticket->queue_number)
            ->count();

        return $ahead * $ticket->clinic->service_minutes;
    }

    private function activeClinicsWithWaitingCount(): EloquentCollection
    {
        return Clinic::query()
            ->where('is_active', true)
            ->withCount(['tickets as waiting_count' => fn (Builder $query) => $query
                ->notExpired()
                ->whereDate('visit_date', today())
                ->where('status', QueueTicket::STATUS_WAITING)])
            ->orderBy('name')
            ->get();
    }
}
