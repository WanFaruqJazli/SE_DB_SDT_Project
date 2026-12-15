<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScreeningSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [1, 'If you point at something across the room, does your child look at it?', 'yes'],
            [2, 'Have you ever wondered if your child might be deaf?', 'no'],
            [3, 'Does your child play pretend or make-believe?', 'yes'],
            [4, 'Does your child like climbing on things?', 'yes'],
            [5, 'Does your child make unusual finger movements near his or her eyes?', 'no'],
            [6, 'Does your child point with one finger to ask for something or to get help?', 'yes'],
            [7, 'Does your child point with one finger to show you something interesting?', 'yes'],
            [8, 'Is your child interested in other children?', 'yes'],
            [9, 'Does your child show you things by bringing them to you or holding them up for you to see—not to get help, but just to share?', 'yes'],
            [10, 'Does your child respond when you call his or her name?', 'yes'],
            [11, 'When you smile at your child, does he or she smile back at you?', 'yes'],
            [12, 'Does your child get upset by everyday noises?', 'no'],
            [13, 'Does your child walk?', 'yes'],
            [14, 'Does your child look you in the eye when you are talking to him or her, playing with him or her, or dressing him or her?', 'yes'],
            [15, 'Does your child try to copy what you do?', 'yes'],
            [16, 'If you turn your head to look at something, does your child look around to see what you are looking at?', 'yes'],
            [17, 'Does your child try to get you to watch him or her?', 'yes'],
            [18, 'Does your child understand when you tell him or her to do something?', 'yes'],
            [19, 'If something new happens, does your child look at your face to see how you feel about it?', 'yes'],
            [20, 'Does your child like movement activities?', 'yes'],
        ];

        foreach ($questions as [$order, $text, $expected]) {
            DB::table('questions')->updateOrInsert(
                ['question_order' => $order],
                [
                    'question_text'   => $text,
                    'expected_answer' => $expected,
                ]
            );
        }
    }
}