<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class AdminReportController extends Controller
{
    private const WITH = ['reporter', 'reportedUser', 'product', 'handler'];

    /** Filter: ?status=pending|reviewed|resolved|dismissed */
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate(['status' => ['nullable', 'in:pending,reviewed,resolved,dismissed']]);

        $reports = Report::with(self::WITH)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->paginate(15);

        return ReportResource::collection($reports);
    }

    public function show(int $id): ReportResource
    {
        return new ReportResource(Report::with(self::WITH)->findOrFail($id));
    }

    /** Mengubah status laporan. resolved/dismissed wajib disertai catatan. */
    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:reviewed,resolved,dismissed'],
            'admin_note' => ['required_if:status,resolved,dismissed', 'nullable', 'string', 'min:5', 'max:1000'],
        ], [
            'admin_note.required_if' => 'Catatan wajib diisi saat laporan diselesaikan atau ditolak.',
        ]);

        $report = Report::findOrFail($id);

        if (in_array($report->status, ['resolved', 'dismissed'], true)) {
            throw ValidationException::withMessages(['status' => ['Laporan ini sudah ditutup.']]);
        }

        $report->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? $report->admin_note,
            'handled_by' => $request->user()->id,
        ]);

        ActivityLogger::log($request->user(), "report.{$data['status']}", $report, "Laporan #{$report->id} menjadi {$data['status']}.");

        return response()->json([
            'message' => 'Laporan diperbarui.',
            'report' => new ReportResource($report->fresh(self::WITH)),
        ]);
    }
}
