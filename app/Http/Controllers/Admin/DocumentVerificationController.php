<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $docTypeFilter = $request->input('doc_type');
        $statusFilter = $request->input('status');
        $search = trim((string) $request->input('search', ''));

        $customers = User::query()
            ->where('role', UserRole::Customer)
            ->where(function ($q) {
                $q->whereNotNull('ktp_path')
                    ->orWhereNotNull('sim_path')
                    ->orWhereIn('ktp_status', ['pending', 'verified', 'rejected'])
                    ->orWhereIn('sim_status', ['pending', 'verified', 'rejected']);
            })
            ->with(['bookings' => fn ($q) => $q->latest()->limit(1)])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhereHas('bookings', fn ($b) => $b->where('booking_code', 'like', "%{$search}%"));
                });
            })
            ->latest('updated_at')
            ->get();

        // Flatten into document rows (KTP & SIM) matching Stitch Document Verification table
        $documents = collect();
        foreach ($customers as $customer) {
            $latestBooking = $customer->bookings->first();
            foreach (['ktp' => 'e-KTP', 'sim' => 'SIM A'] as $key => $label) {
                $path = $customer->{$key . '_path'};
                $status = $customer->{$key . '_status'} ?: 'unverified';
                if (! $path && $status === 'unverified') {
                    continue;
                }
                if ($docTypeFilter && $docTypeFilter !== $key) {
                    continue;
                }
                if ($statusFilter && $statusFilter !== $status) {
                    continue;
                }
                $documents->push((object) [
                    'user' => $customer,
                    'type' => $key,
                    'type_label' => $label,
                    'status' => $status,
                    'path' => $path,
                    'uploaded_at' => $customer->{$key . '_uploaded_at'} ?? $customer->updated_at,
                    'verified_at' => $customer->{$key . '_verified_at'},
                    'rejection_reason' => $customer->{$key . '_rejection_reason'},
                    'booking_code' => $latestBooking?->booking_code ?? '—',
                    'preview_url' => $path ? route('admin.documents.preview', [$customer, $key]) : null,
                ]);
            }
        }

        $summary = [
            'pending' => User::where('role', UserRole::Customer)->where('ktp_status', 'pending')->count()
                + User::where('role', UserRole::Customer)->where('sim_status', 'pending')->count(),
            'verified' => User::where('role', UserRole::Customer)->where('ktp_status', 'verified')->count()
                + User::where('role', UserRole::Customer)->where('sim_status', 'verified')->count(),
            'rejected' => User::where('role', UserRole::Customer)->where('ktp_status', 'rejected')->count()
                + User::where('role', UserRole::Customer)->where('sim_status', 'rejected')->count(),
            'total_customers_verified' => User::where('role', UserRole::Customer)
                ->where('ktp_status', 'verified')
                ->where('sim_status', 'verified')
                ->count(),
        ];

        $docPage = max(1, (int) $request->input('page', 1));
        $docPerPage = $this->resolvePerPage($request, 10);
        $documents = new LengthAwarePaginator(
            $documents->forPage($docPage, $docPerPage)->values(),
            $documents->count(),
            $docPerPage,
            $docPage,
            [
                'path' => $request->url(),
                'query' => $request->except('page'),
            ]
        );

        return view('admin.documents.index', compact('documents', 'summary'));
    }

    public function preview(User $user, string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['ktp', 'sim'], true), 404);
        $path = $user->{$type . '_path'};
        abort_unless($path, 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404, 'File dokumen tidak ditemukan.');
    }

    public function verify(Request $request, User $user, string $type): RedirectResponse
    {
        abort_unless(in_array($type, ['ktp', 'sim'], true), 404);

        $user->update([
            $type . '_status' => 'verified',
            $type . '_verified_at' => now(),
            $type . '_rejection_reason' => null,
            'documents_verified_by' => $request->user()->id,
        ]);

        AdminActivityLog::record(
            $request->user(),
            'Verifikasi Dokumen ' . strtoupper($type),
            'Verifikasi Dokumen',
            "Menyetujui dokumen " . strtoupper($type) . " milik {$user->name}."
        );

        return back()->with('success', 'Dokumen ' . strtoupper($type) . " milik {$user->name} berhasil diverifikasi.");
    }

    public function reject(Request $request, User $user, string $type): RedirectResponse
    {
        abort_unless(in_array($type, ['ktp', 'sim'], true), 404);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'Alasan penolakan dokumen wajib diisi.',
        ]);

        $user->update([
            $type . '_status' => 'rejected',
            $type . '_verified_at' => null,
            $type . '_rejection_reason' => $validated['reason'],
            'documents_verified_by' => $request->user()->id,
        ]);

        AdminActivityLog::record(
            $request->user(),
            'Tolak Dokumen ' . strtoupper($type),
            'Verifikasi Dokumen',
            "Menolak dokumen " . strtoupper($type) . " milik {$user->name}: {$validated['reason']}"
        );

        return back()->with('success', 'Dokumen ' . strtoupper($type) . " milik {$user->name} ditolak dan pelanggan akan diminta unggah ulang.");
    }
}
