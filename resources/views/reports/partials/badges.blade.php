@php
    $value = $value ?? null;
    $styles = match ($type) {
        'risk' => [
            'Low Risk' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Medium Risk' => 'bg-amber-50 text-amber-700 border-amber-200',
            'High Risk' => 'bg-rose-50 text-rose-700 border-rose-200',
        ],
        'referral' => [
            'pending' => 'bg-slate-100 text-slate-700 border-slate-200',
            'in_review' => 'bg-sky-50 text-sky-700 border-sky-200',
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        ],
        default => [
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'in_progress' => 'bg-slate-100 text-slate-600 border-slate-200',
        ],
    };
    $class = $styles[$value] ?? 'bg-slate-100 text-slate-500 border-slate-200';
    $label = $value ? ucwords(str_replace('_', ' ', $value)) : 'Not screened';
@endphp
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $class }}">{{ $label }}</span>
