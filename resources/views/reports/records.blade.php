@extends('layouts.aware_admin')

@section('title', 'Screening Records')
@section('page_title', 'Screening Records')
@section('page_subtitle', 'Monitor child profiles, screening history and cases needing further attention')

@section('content')
<form method="GET" action="{{ route('reports.records') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[14rem]">
        <label for="search" class="block text-xs font-semibold text-slate-600 mb-1">Search</label>
        <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Child name, IC number or parent ID"
               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
    </div>
    <div>
        <label for="risk" class="block text-xs font-semibold text-slate-600 mb-1">Latest risk level</label>
        <select id="risk" name="risk" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All</option>
            @foreach (\App\Services\ReportService::RISK_LEVELS as $level)
                <option value="{{ $level }}" @selected(($filters['risk'] ?? '') === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-700 py-2">
        <input type="checkbox" name="attention" value="1" @checked(! empty($filters['attention'])) class="rounded border-slate-300">
        Needs attention only
    </label>
    <label class="flex items-center gap-2 text-sm text-slate-700 py-2">
        <input type="checkbox" name="monitored" value="mine" @checked(($filters['monitored'] ?? null) === 'mine') class="rounded border-slate-300">
        Monitored by me
    </label>
    <button class="bg-teal-primary hover:bg-teal-dark text-white text-sm font-semibold px-5 py-2 rounded-lg">Filter</button>
    @if (array_filter($filters))
        <a href="{{ route('reports.records') }}" class="text-sm text-slate-500 hover:text-slate-800 py-2">Clear</a>
    @endif
</form>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm mt-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="font-semibold text-slate-800">Child Profiles <span class="text-sm font-medium text-slate-500">({{ $children->total() }})</span></h2>
        <span class="text-xs text-slate-500">Sorted by highest latest risk</span>
    </div>

    @if ($children->isEmpty())
        <p class="px-6 py-12 text-center text-sm text-slate-500">No child profiles match these filters.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="text-left px-5 py-3">Child</th>
                        <th class="text-left px-5 py-3">Age / Gender</th>
                        <th class="text-left px-5 py-3">Parent</th>
                        <th class="text-left px-5 py-3">Screenings</th>
                        <th class="text-left px-5 py-3">Latest Screening</th>
                        <th class="text-left px-5 py-3">Latest Risk</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($children as $child)
                        <tr class="hover:bg-slate-50 {{ $child->latest_risk === 'High Risk' ? 'bg-rose-50/40' : '' }}">
                            <td class="px-5 py-3">
                                <div class="font-semibold text-slate-800 flex items-center gap-2">
                                    {{ $child->c_name }}
                                    @if ($child->needs_attention)
                                        <span class="text-[10px] font-bold uppercase tracking-wide text-rose-700 bg-rose-100 rounded px-1.5 py-0.5">Attention</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">ID {{ $child->child_id }} · IC {{ $child->ic_num }}</div>
                            </td>
                            <td class="px-5 py-3">{{ $child->age }}<div class="text-xs text-slate-500">{{ $child->gender }}</div></td>
                            <td class="px-5 py-3">{{ $child->parent_id }}<div class="text-xs text-slate-500">{{ $child->contact_no }}</div></td>
                            <td class="px-5 py-3 font-semibold">{{ $child->screenings }}</td>
                            <td class="px-5 py-3">
                                @if ($child->latest_date)
                                    {{ \Carbon\Carbon::parse($child->latest_date)->format('d M Y') }}
                                    <div class="text-xs text-slate-500">Score {{ $child->latest_score }}/20</div>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">@include('reports.partials.badges', ['type' => 'risk', 'value' => $child->latest_risk])</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('reports.records.child', $child->child_id) }}" class="text-sm font-semibold text-teal-primary hover:underline">History →</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $children->links() }}</div>
    @endif
</section>
@endsection
