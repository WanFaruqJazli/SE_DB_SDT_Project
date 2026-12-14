@extends('layouts.screening_portal')
@section('title', 'Send Recommendation')
@section('page_title', 'Send Follow-up Recommendation')
@section('page_subtitle', 'Notify a parent about recommended next steps for their child.')
@section('content')
@include('notifications.dashboard')
<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <h2 class="font-bold mb-2">New notification</h2>
    <p class="text-sm text-slate-500 mb-5">Only assigned children whose latest screening shows medium or high risk are listed. Recommendations are not diagnoses or appointment bookings.</p>
    @if($assessments->isEmpty())
        <p class="text-sm text-slate-600">There are no eligible assigned screening results yet.</p>
    @else
        <form action="{{ route('notifications.store') }}" method="POST" class="space-y-5">@csrf
            <div><label class="block text-sm font-semibold mb-2" for="assessment_id">Parent / Child</label>
                <select id="assessment_id" name="assessment_id" class="w-full border border-slate-300 rounded-lg p-3 text-sm" required>
                    <option value="">Select a parent and child</option>
                    @foreach($assessments as $assessment)
                        <option value="{{ $assessment->assessment_id }}" @selected(old('assessment_id') == $assessment->assessment_id)>{{ $assessment->u_name }} — {{ $assessment->c_name }} ({{ $assessment->risk_level }})</option>
                    @endforeach
                </select>@error('assessment_id')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
            </div>
            <div><label class="block text-sm font-semibold mb-2" for="message">Recommended next steps</label>
                <textarea id="message" name="message" rows="7" maxlength="2000" required class="w-full border border-slate-300 rounded-lg p-3 text-sm" placeholder="Write a recommendation for the selected parent...">{{ old('message') }}</textarea>@error('message')<p class="text-red-700 text-sm">{{ $message }}</p>@enderror
            </div>
            <button class="bg-teal-primary rounded-lg px-4 py-2 text-white text-sm font-semibold">Send notification</button>
        </form>
    @endif
    <a class="inline-block mt-5 text-sm text-teal-primary" href="{{ route('notifications.index') }}">← Back to notifications</a>
</div>
@endsection
