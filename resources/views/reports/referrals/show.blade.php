@extends('layouts.aware_admin')

@section('title', 'Referral #'.$referral->recommendation_id)
@section('page_title', 'Referral #'.$referral->recommendation_id)
@section('page_subtitle', $referral->c_name.' · issued '.\Carbon\Carbon::parse($referral->date_issued)->format('d M Y'))

@section('content')
<a href="{{ route('reports.referrals.index', $listContext) }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">← Back to referrals</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-4">
    <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <h2 class="font-semibold text-slate-800">Recommendation</h2>
            @include('reports.partials.badges', ['type' => 'risk', 'value' => $referral->risk_category])
            @include('reports.partials.badges', ['type' => 'referral', 'value' => $referral->referral_status])
        </div>
        <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Recommended follow-up action</h3>
        <p class="mt-2 text-sm leading-relaxed text-slate-700">{{ $referral->follow_up_action }}</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 text-sm">
            <div><div class="text-xs text-slate-500">Assessment</div><div class="font-semibold">#{{ $referral->assessment_id }}</div></div>
            <div><div class="text-xs text-slate-500">Date completed</div><div class="font-semibold">{{ \Carbon\Carbon::parse($referral->date_completed)->format('d M Y') }}</div></div>
            <div><div class="text-xs text-slate-500">Total score</div><div class="font-semibold">{{ $referral->total_score }}/20</div></div>
            <div><div class="text-xs text-slate-500">Assigned to</div><div class="font-semibold">{{ $referral->admin_id ? ($referral->admin_name ?? $referral->admin_id) : 'Unassigned' }}</div></div>
        </div>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Update Referral Status</h2>
        @if ($canUpdate)
            <form method="POST" action="{{ route('reports.referrals.update_status', ['recommendationId' => $referral->recommendation_id] + $listContext) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <fieldset class="space-y-2">
                    <legend class="sr-only">Referral status</legend>
                    @foreach (\App\Services\ReportService::REFERRAL_STATUSES as $s)
                        <label class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2.5 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="referral_status" value="{{ $s }}" @checked(old('referral_status', $referral->referral_status) === $s)>
                            <span class="text-sm font-medium">{{ ucwords(str_replace('_', ' ', $s)) }}</span>
                        </label>
                    @endforeach
                </fieldset>
                <label class="block text-sm font-medium text-slate-700">Follow-up remarks
                    <textarea name="remarks" rows="3" maxlength="1000" class="mt-1 w-full rounded-lg border border-slate-300 p-2">{{ old('remarks') }}</textarea>
                </label>
                @error('remarks')<p class="text-sm text-rose-700">{{ $message }}</p>@enderror
                <button type="submit" class="w-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-4 py-2.5 rounded-lg">{{ $referral->admin_id ? 'Save status' : 'Claim & Save' }}</button>
                @if (! $referral->admin_id)
                    <p class="text-xs text-slate-500">Saving assigns this referral to you for follow-up.</p>
                @endif
            </form>
        @else
            <p class="text-sm text-slate-600">This referral is being followed up by <strong>{{ $referral->admin_name ?? $referral->admin_id }}</strong>. Only they can update its status.</p>
        @endif
    </section>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-6">
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-800 mb-4">Child</h2>
        <dl class="text-sm space-y-2">
            <div class="flex justify-between"><dt class="text-slate-500">Name</dt><dd class="font-medium">{{ $referral->c_name }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Age</dt><dd>{{ $referral->age }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Gender</dt><dd>{{ $referral->gender }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">IC number</dt><dd class="font-mono text-xs">{{ $referral->ic_num }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Parent</dt><dd>{{ $referral->parent_id }} ({{ $referral->relationship_to_child }})</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Contact</dt><dd class="font-medium">{{ $referral->contact_no }}</dd></div>
        </dl>
        <a href="{{ route('reports.records.child', $referral->child_id) }}" class="inline-block mt-4 text-sm font-semibold text-teal-primary hover:underline">Full child record →</a>
    </section>

    <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100"><h2 class="font-semibold text-slate-800">Screening History</h2></div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr><th class="text-left px-6 py-3">Assessment</th><th class="text-left px-6 py-3">Date</th><th class="text-left px-6 py-3">Score</th><th class="text-left px-6 py-3">Risk</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($history as $row)
                    <tr class="{{ $row->assessment_id == $referral->assessment_id ? 'bg-sky-50' : '' }}">
                        <td class="px-6 py-3">#{{ $row->assessment_id }}</td>
                        <td class="px-6 py-3">{{ $row->date_completed ? \Carbon\Carbon::parse($row->date_completed)->format('d M Y') : '—' }}</td>
                        <td class="px-6 py-3">{{ $row->total_score }}/20</td>
                        <td class="px-6 py-3">@include('reports.partials.badges', ['type' => 'risk', 'value' => $row->risk_level])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</div>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 font-semibold text-slate-800">Referral Follow-up History</h2>
    <ul class="divide-y divide-slate-100 text-sm">
        @forelse ($followUpHistory as $event)
            <li class="py-3">
                @if ($event->previous_status === $event->new_status)
                    <p class="font-medium text-slate-800">Added a note</p>
                @else
                    <p class="font-medium text-slate-800">{{ $event->previous_status ? str($event->previous_status)->headline() : 'Unspecified' }} → {{ str($event->new_status)->headline() }}</p>
                @endif
                <p class="text-slate-600">{{ $event->actor_name }} ({{ $event->username }}) · {{ \Carbon\Carbon::parse($event->updated_at)->format('d M Y, H:i') }}</p>
                @if (filled($event->remarks))
                    <div class="mt-2 rounded-lg bg-slate-50 px-3 py-2">
                        <p class="text-xs font-semibold text-slate-600">Follow-up note</p>
                        <p class="mt-1 whitespace-pre-line text-slate-700">{{ $event->remarks }}</p>
                    </div>
                @endif
            </li>
        @empty
            <li class="text-slate-500">No follow-up changes have been recorded.</li>
        @endforelse
    </ul>
</section>
@endsection
