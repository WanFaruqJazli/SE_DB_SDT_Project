<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-ice text-teal-primary font-bold text-2xl flex items-center justify-center shrink-0">
            {{ $children->count() }}
        </div>
        <div>
            <h2 class="text-base font-bold text-slate-800">Child Profile</h2>
            <p class="text-xs text-slate-500 mt-0.5">Registered child profiles under your account</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-ice text-teal-primary font-bold text-2xl flex items-center justify-center shrink-0">
            {{ $assessmentCount }}
        </div>
        <div>
            <h2 class="text-base font-bold text-slate-800">M-CHAT-R Assessments</h2>
            <p class="text-xs text-slate-500 mt-0.5">Completed and saved developmental screenings</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h2 class="text-base font-bold text-slate-800">My children</h2>
            <p class="text-xs text-slate-500 mt-0.5">Quick access to child profiles, screenings, and communication boards</p>
        </div>
        <a href="{{ route('children.index') }}"
           class="px-3.5 py-2 rounded-xl border border-slate-200 bg-ice/60 hover:bg-ice text-teal-primary text-xs font-semibold transition">
            Manage Child Profiles &rarr;
        </a>
    </div>

    @if ($children->isEmpty())
        <div class="bg-ice/60 border border-slate-200/80 rounded-2xl p-8 text-center">
            <h3 class="text-sm font-bold text-slate-800">No Child Profiles Yet</h3>
            <p class="text-xs text-slate-500 mt-1">Register your child's profile to start M-CHAT-R screening and communication boards.</p>
            <a href="{{ route('children.create') }}"
               class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm transition">
                + Add Child Profile
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach ($children as $child)
                <div class="rounded-2xl border border-slate-200/80 bg-[#FBFDFA] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-slate-300 transition">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-ice text-teal-primary font-bold text-base flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($child->c_name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 text-sm">{{ $child->c_name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                @if ($child->date_of_birth)
                                    DOB: {{ $child->date_of_birth->format('d M Y') }} ({{ $child->date_of_birth->age }} yrs)
                                @else
                                    Child Profile #{{ $child->child_id }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('screening.create', $child->child_id) }}"
                           class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                            Start Screening
                        </a>
                        <a href="{{ route('children.show', $child->child_id) }}"
                           class="px-4 py-2 rounded-xl bg-teal-primary text-white text-xs font-semibold shadow-sm transition">
                            View profile
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>