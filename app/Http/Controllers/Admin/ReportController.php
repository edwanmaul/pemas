<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status','all');
        $query = Report::with('user')->latest();

        if (in_array($status, ['pending','in_process','resolved'])) {
            $query->where('status',$status);
        }

        $reports = $query->paginate(15)->withQueryString();
        return view('admin.reports.index', compact('reports','status'));
    }

    public function show(Report $report)
    {
        $report->load('user','responses.user');
        return view('admin.reports.show', compact('report'));
    }

    public function respond(Request $request, Report $report)
    {
        $validated = $request->validate([
            'message' => ['required','string','max:2000'],
            'status'  => ['required','in:pending,in_process,resolved'],
        ]);

        ReportResponse::create([
            'report_id' => $report->id,
            'user_id'   => auth()->id(),
            'message'   => $validated['message'],
        ]);

        $report->update(['status' => $validated['status']]);

        return back()->with('success','Tanggapan terkirim & status diperbarui.');
    }

    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required','in:pending,in_process,resolved'],
        ]);

        $report->update(['status' => $validated['status']]);
        return back()->with('success','Status diperbarui.');
    }

    
}
