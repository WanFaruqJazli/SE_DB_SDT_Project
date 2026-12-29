@extends('layouts.aware_admin')

@section('title', 'Screening History — '.$child->c_name)
@section('page_title', 'Screening History')
@section('page_subtitle', $child->c_name.' · Child ID '.$child->child_id)

@section('content')
<a href="{{ route('reports.records') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">← Back to screening records</a>
<a href="{{ route('reports.archive', ['report_type' => 'child-screening-history', 'child_id' => $child->child_id]) }}"
   class="ml-4 text-sm font-semibold text-teal-primary hover:underline">Generate child history report</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-4">
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Child Profile</h2>
        <dl class="text-sm space-y-2.5">
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Name</dt><dd class="font-medium text-right">{{ $child->c_name }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Date of birth</dt><dd class="text-right">{{ \Carbon\Carbon::parse($child->date_of_birth)->format('d M Y') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Age</dt><dd class="text-right">{{ $child->age }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Gender</dt><dd class="text-right">{{ $child->gender }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">IC number</dt><dd class="font-mono text-xs text-right">{{ $child->ic_num }}</dd></div>
            <div><dt class="text-slate-500">Medical history</dt><dd class="mt-1">{{ $child->medical_history ?: '—' }}</dd></div>
        </dl>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Parent Contact</h2>
        <dl class="text-sm space-y-2.5">
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Name</dt><dd class="font-medium text-right">{{ $child->u_name ?? '—' }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Parent ID</dt><dd class="text-right">{{ $child->parent_id }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Relationship</dt><dd class="text-right">{{ $child->relationship_to_child }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Phone</dt><dd class="font-medium text-right">{{ $child->contact_no }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-slate-500">Email</dt><dd class="text-right">{{ $child->u_email ?? '—' }}</dd></div>
            <div><dt class="text-slate-500">Address</dt><dd class="mt-1">{{ $child->address }}</dd></div>
        </dl>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Summary</h2>
        @php $completed = $history->where('assessment_status', 'completed'); $latest = $completed->first(); @endphp
        <div class="text-sm space-y-3">
            <div class="flex justify-between"><span class="text-slate-500">Completed screenings</span><span class="font-semibold">{{ $completed->count() }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">In progress</span><span class="font-semibold">{{ $history->count() - $completed->count() }}</span></div>
            <div class="flex justify-between items-center"><span class="text-slate-500">Latest risk</span>@include('reports.partials.badges', ['type' => 'risk', 'value' => $latest?->risk_level])</div>
            @if ($latest && in_array($latest->risk_level, ['Medium Risk', 'High Risk'], true))
                <p class="rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs p-3">This child requires further attention. Check the referral follow-up status below.</p>
            @endif
        </div>
    </section>
</div>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
    <div class="px-6 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-800">Screening Assessments</h2></div>
    @if ($history->isEmpty())
        <p class="px-6 py-10 text-center text-sm text-slate-500">This child has not been screened yet.</p>
    @else
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="text-left px-6 py-3">Assessment</th>
                    <th class="text-left px-6 py-3">Date</th>
                    <th class="text-left px-6 py-3">Status</th>
                    <th class="text-left px-6 py-3">Total Score</th>
                    <th class="text-left px-6 py-3">Risk Level</th>
                    <th class="text-left px-6 py-3">Referral</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($history as $row)
                    <tr>
                        <td class="px-6 py-3 text-slate-500">
                            @if ($row->assessment_status === 'completed')
                                <a href="{{ route('reports.archive', ['report_type' => 'mchat-assessment', 'assessment_id' => $row->assessment_id]) }}"
                                   class="font-semibold text-teal-primary hover:underline" aria-label="Generate assessment {{ $row->assessment_id }} report">#{{ $row->assessment_id }}</a>
                            @else
                                #{{ $row->assessment_id }}
                            @endif
                        </td>
                        <td class="px-6 py-3">{{ $row->date_completed ? \Carbon\Carbon::parse($row->date_completed)->format('d M Y') : '—' }}</td>
                        <td class="px-6 py-3">@include('reports.partials.badges', ['type' => 'assessment', 'value' => $row->assessment_status])</td>
                        <td class="px-6 py-3 font-semibold">{{ $row->total_score }}/20</td>
                        <td class="px-6 py-3">@include('reports.partials.badges', ['type' => 'risk', 'value' => $row->risk_level])</td>
                        <td class="px-6 py-3">
                            @if ($row->recommendation_id)
                                <a href="{{ route('reports.referrals.show', $row->recommendation_id) }}" class="inline-flex items-center gap-2 hover:underline">
                                    @include('reports.partials.badges', ['type' => 'referral', 'value' => $row->referral_status])
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
