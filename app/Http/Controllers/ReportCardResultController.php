<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportCardResultRequest;
use App\Models\ReportCard;
use App\Models\ReportCardResult;
use App\Models\SubjectResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportCardResultController extends Controller
{
    /**
     * Display all report-card results.
     */
    public function index(Request $request): View
    {
        $query = ReportCardResult::with([
            'reportCard',
            'subjectResult',
        ]);

        if ($request->filled('report_card_id')) {
            $query->where(
                'report_card_id',
                $request->integer('report_card_id')
            );
        }

        if ($request->filled('subject_result_id')) {
            $query->where(
                'subject_result_id',
                $request->integer('subject_result_id')
            );
        }

        $reportCardResults = $query
            ->latest('id')
            ->paginateForIndex(15)
            ->withQueryString();

        return view(
            'admin.report-card-results.index',
            compact('reportCardResults')
        );
    }

    /**
     * Show the create form.
     */
    public function create(): View
    {
        $reportCards = ReportCard::query()->get();

        $subjectResults = SubjectResult::query()->get();

        return view(
            'admin.report-card-results.create',
            compact('reportCards', 'subjectResults')
        );
    }

    /**
     * Save a report-card result.
     */
    public function store(
        StoreReportCardResultRequest $request
    ): RedirectResponse {
        ReportCardResult::create($request->validated());

        return redirect()
            ->route('admin.report-card-results.index')
            ->with(
                'success',
                'Report-card result created successfully.'
            );
    }

    /**
     * Display one report-card result.
     */
    public function show(
        ReportCardResult $report_card_result
    ): View {
        $report_card_result->load([
            'reportCard',
            'subjectResult',
        ]);

        return view(
            'admin.report-card-results.show',
            ['reportCardResult' => $report_card_result]
        );
    }

    /**
     * Show the edit form.
     */
    public function edit(
        ReportCardResult $report_card_result
    ): View {
        $reportCards = ReportCard::query()->get();

        $subjectResults = SubjectResult::query()->get();

        return view(
            'admin.report-card-results.edit',
            [
                'reportCardResult' => $report_card_result,
                'reportCards' => $reportCards,
                'subjectResults' => $subjectResults,
            ]
        );
    }

    /**
     * Update a report-card result.
     */
    public function update(
        StoreReportCardResultRequest $request,
        ReportCardResult $report_card_result
    ): RedirectResponse {
        $report_card_result->update($request->validated());

        return redirect()
            ->route('admin.report-card-results.index')
            ->with(
                'success',
                'Report-card result updated successfully.'
            );
    }

    /**
     * Delete a report-card result.
     */
    public function destroy(
        ReportCardResult $report_card_result
    ): RedirectResponse {
        $report_card_result->delete();

        return redirect()
            ->route('admin.report-card-results.index')
            ->with(
                'success',
                'Report-card result deleted successfully.'
            );
    }
}
