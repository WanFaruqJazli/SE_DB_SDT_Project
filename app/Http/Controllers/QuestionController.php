<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    protected function ensureAdmin(): void
    {
        $user = Auth::user();
        abort_if(($user?->u_role ?? 'parent') === 'parent', 403, 'Only NGO Administrators can manage M-CHAT-R questions.');
    }

    public function index()
    {
        $this->ensureAdmin();

        $questions = Question::orderBy('question_order')->get();

        return view('questions.index', compact('questions'));
    }

    public function edit(Question $question)
    {
        $this->ensureAdmin();

        return view('questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'question_text'   => ['required', 'string', 'max:500'],
            'question_order'  => ['required', 'integer', 'min:1', 'max:100'],
            'expected_answer' => ['required', 'in:yes,no'],
        ]);

        $question->update([
            'question_text'   => $validated['question_text'],
            'question_order'  => $validated['question_order'],
            'expected_answer' => $validated['expected_answer'],
            'last_updated'    => now(),
            'updated_by'      => Auth::user()->u_name ?? Auth::user()->username,
        ]);

        return redirect()
            ->route('questions.index')
            ->with('success', "Question #{$validated['question_order']} updated successfully.");
    }
}