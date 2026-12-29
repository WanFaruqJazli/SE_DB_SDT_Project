@extends('layouts.screening_portal')

@section('title', 'Download Screening Reports')
@section('page_title', 'Download Screening Reports')
@section('page_subtitle', 'PDF reports prepared by your NGO administrator')

@section('content')
<a href="{{ route('screening.history') }}" class="text-sm font-semibold text-teal-primary">← Back to Results &amp; History</a>

<div class="mt-4 space-y-3">
    @forelse ($reports as $report)
        <article class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <h2 class="text-base font-semibold text-slate-800">{{ $report->report_name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $report->assessments->first()?->child?->c_name }} · {{ $report->generated_at->format('d M Y') }}</p>
            </div>
            <a href="{{ route('screening.reports.download', $report->report_id) }}" class="rounded-lg bg-teal-primary px-4 py-2 text-sm font-semibold text-white">Download PDF</a>
        </article>
    @empty
        <p class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">No reports have been prepared for your children yet.</p>
    @endforelse
    {{ $reports->links() }}
</div>
@endsection
