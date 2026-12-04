<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AdminReportPageController extends Controller
{
    private const STATUSES = [
        'pending',
        'reviewed',
        'resolved',
        'dismissed',
    ];

    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending,reviewed,resolved,dismissed'],
        ]);

        $query = Report::with([
            'reporter',
            'reportedUser',
            'product',
            'handler',
        ]);

        if (!empty($filters['q'])) {
            $keyword = $filters['q'];

            $query->where(function ($search) use ($keyword) {
                $search->where('reason', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('reporter', function ($reporter) use ($keyword) {
                        $reporter->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('reportedUser', function ($reportedUser) use ($keyword) {
                        $reportedUser->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $reports = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'reviewed' => Report::where('status', 'reviewed')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports.daftar-laporan', compact(
            'reports',
            'statistics'
        ));
    }

    public function show(Request $request, int $id): View
    {
        $this->authorizeAdmin($request);

        $report = Report::with([
            'reporter',
            'reportedUser',
            'product',
            'handler',
        ])->findOrFail($id);

        return view('admin.reports.detail-laporan', compact('report'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'status' => ['required', 'in:reviewed,resolved,dismissed'],
            'admin_note' => [
                'required_if:status,resolved,dismissed',
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
        ], [
            'admin_note.required_if' => 'Catatan wajib diisi saat laporan diselesaikan atau ditolak.',
            'admin_note.min' => 'Catatan minimal 5 karakter.',
        ]);

        $report = Report::findOrFail($id);

        if (in_array($report->status, ['resolved', 'dismissed'], true)) {
            throw ValidationException::withMessages([
                'status' => ['Laporan ini sudah ditutup dan tidak dapat diubah lagi.'],
            ]);
        }

        $report->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $report->admin_note,
            'handled_by' => $request->user()->id,
        ]);

        ActivityLogger::log(
            $request->user(),
            "report.{$data['status']}",
            $report,
            "Laporan #{$report->id} menjadi {$data['status']}."
        );

        return redirect()
            ->route('admin.reports.show', $report->id)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}
