@extends('layouts.screening_portal')

@section('title', 'Report Dashboard')
@section('page_title', 'Report Dashboard')
@section('page_subtitle', 'Review high-risk screening cases and prepare reports.')

@section('content')
    <!-- Interface only. P004 will provide the actual report data and printing. -->
    <div class="rounded-lg bg-ice border border-slate-200 p-4 mb-5 text-sm text-slate-700">
        <strong>Interface preview</strong>
        <p class="mt-1">The Report Module (P004) is not connected yet. This screen is the navigation destination from the NGO notification module.</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="font-semibold">High-Risk Screening Report</h2>
            <button type="button" disabled class="bg-slate-200 text-slate-500 rounded-lg px-4 py-2 text-sm cursor-not-allowed" title="Printing will be available when P004 is implemented">Print report</button>
        </div>
        @if($notification)
            <div class="border-l-4 border-red-500 bg-red-50 p-4 rounded-r-lg">
                <p class="text-sm font-semibold text-red-700">Selected notification: {{ $notification->n_type }}</p>
                @if($notification->assessment_id)
                    <p class="text-xs mt-2">Assessment reference: #{{ $notification->assessment_id }}</p>
                @endif
                <p class="text-sm mt-2 whitespace-pre-wrap">{{ $notification->n_message }}</p>
            </div>
            <p class="text-xs text-slate-500 mt-4">This is the selected alert, not a generated screening report.</p>
        @else
            <p class="text-sm text-slate-500">Open a high-risk notification to see its case reference here. The report table and print action will be implemented in P004.</p>
        @endif
        <a href="{{ route('notifications.index') }}" class="inline-block mt-6 text-sm text-teal-primary font-semibold">← Back to Notifications</a>
    </div>
@endsection
