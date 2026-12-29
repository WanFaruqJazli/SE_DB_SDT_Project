@extends('layouts.aware_admin')

@section('title', 'Referral Follow-up')
@section('page_title', 'Referral Follow-up')
@section('page_subtitle', 'Track referral recommendations and record follow-up progress')

@section('content')
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach ($statusCounts as $status => $count)
        <a href="{{ route('reports.referrals.index', ['status' => $status] + \Illuminate\Support\Arr::except($listContext, ['page'])) }}"
           class="bg-white rounded-2xl border shadow-sm p-4 {{ ($filters['status'] ?? null) === $status ? 'border-teal-primary ring-2 ring-sky-100' : 'border-slate-200' }}">
            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ ucwords(str_replace('_', ' ', $status)) }}</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $count }}</div>
        </a>
    @endforeach
</div>

<form method="GET" action="{{ route('reports.referrals.index') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[12rem]">
        <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Search child</label>
        <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or IC number"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
        <select id="status" name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All</option>
            @foreach (\App\Services\ReportService::REFERRAL_STATUSES as $s)
                <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="risk" class="block text-xs font-semibold text-slate-600 mb-1">Risk category</label>
        <select id="risk" name="risk" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All</option>
            @foreach (\App\Services\ReportService::RISK_LEVELS as $level)
                <option value="{{ $level }}" @selected(($filters['risk'] ?? '') === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="assigned" class="block text-xs font-semibold text-slate-600 mb-1">Assigned</label>
        <select id="assigned" name="assigned" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Everyone</option>
            <option value="mine" @selected(($filters['assigned'] ?? '') === 'mine')>Followed up by me</option>
            <option value="unassigned" @selected(($filters['assigned'] ?? '') === 'unassigned')>Unassigned</option>
        </select>
    </div>
    <button class="bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-5 py-2 rounded-lg">Filter</button>
    @if (array_filter($filters))
        <a href="{{ route('reports.referrals.index') }}" class="text-sm text-slate-500 hover:text-slate-800 py-2">Clear</a>
    @endif
</form>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
    @if ($referrals->isEmpty())
        <p class="px-6 py-12 text-center text-sm text-slate-500">No referral recommendations match these filters.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left px-5 py-3">Referral</th>
                        <th class="text-left px-5 py-3">Child</th>
                        <th class="text-left px-5 py-3">Screening</th>
                        <th class="text-left px-5 py-3">Risk Category</th>
                        <th class="text-left px-5 py-3 w-1/3">Follow-up Action</th>
                        <th class="text-left px-5 py-3">Status</th>
                        <th class="text-left px-5 py-3 whitespace-nowrap" scope="col">Assigned to</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 align-top">
                    @foreach ($referrals as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <div class="font-medium text-slate-700">#{{ $r->recommendation_id }}</div>
                                <div class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($r->date_issued)->format('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3">
                                <div class="font-semibold text-slate-800">{{ $r->c_name }}</div>
                                <div class="text-xs text-slate-500">{{ $r->parent_id }} · {{ $r->contact_no }}</div>
                            </td>
                            <td class="px-5 py-3">#{{ $r->assessment_id }}<div class="text-xs text-slate-500">Score {{ $r->total_score }}/20</div></td>
                            <td class="px-5 py-3">@include('reports.partials.badges', ['type' => 'risk', 'value' => $r->risk_category])</td>
                            <td class="px-5 py-3 text-slate-600 text-xs leading-relaxed">{{ \Illuminate\Support\Str::limit($r->follow_up_action, 140) }}</td>
                            <td class="px-5 py-3">
                                @include('reports.partials.badges', ['type' => 'referral', 'value' => $r->referral_status])
                            </td>
                            <td class="px-5 py-3 text-sm text-slate-700">
                                @if ($r->admin_id)
                                    {{ $r->admin_name ?? $r->admin_id }}@if ($r->admin_id === $admin->admin_id) <span class="text-xs text-slate-500">(you)</span>@endif
                                @else
                                    <span class="text-slate-500">Unassigned</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('reports.referrals.show', ['recommendationId' => $r->recommendation_id] + $listContext) }}" class="text-sm font-semibold text-teal-primary hover:underline">Open →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $referrals->links() }}</div>
    @endif
</section>
@endsection
