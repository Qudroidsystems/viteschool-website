<?php

namespace App\Support;

/** Words for the "Who it is for" pages. The features on each page come from the admin portal. Keys match Feature::AUDIENCES. */
class Roles
{
    public static function all(): array
    {
        return [
            'management' => [
                'menu' => 'School owners and principals', 'icon' => 'chart-column', 'drawing' => 'portal',
                'title' => 'Know how the school is doing without calling a meeting',
                'lead' => 'See scores, fees and staff in one place, and decide who can change what.',
                'moments' => [
                    ['Before results go out', 'See which score sheets are still empty, have each subject checked, then print whole classes or release results to families.'],
                    ['When money is discussed', 'Open the fees and expenses reports and read the figures as they stand, not as they stood last Friday.'],
                    ['When someone is away', 'Approve the leave, hand the lesson to another teacher for the day, and leave the timetable as it is.'],
                    ['When something looks wrong', 'The staff activity log shows who signed in, what they changed and when.'],
                ],
                'ask' => ['Who in our school should be able to change a score after it is entered?', 'Which parts do we need this term, and which can wait?', 'What should parents see on a report card?'],
            ],
            'teachers' => [
                'menu' => 'Teachers', 'icon' => 'pencil-line', 'drawing' => 'teacher',
                'title' => 'Enter the scores once and let the sums do themselves',
                'lead' => 'Registers, score sheets, comments and lesson notes, on a computer or on your phone.',
                'moments' => [
                    ['First thing in the morning', 'Mark the register on your phone. Parents can see it the same day.'],
                    ['After a test', 'Enter CA scores as you mark. Totals, grades and positions are worked out for you.'],
                    ['Setting an exam', 'Write the questions once. Each student gets them in a different order, and objective answers are marked automatically.'],
                    ['End of term', 'Write comments beside each student\'s scores, with the whole class in front of you.'],
                ],
                'ask' => ['Can I enter scores from home?', 'Who can enter scores for me if I am ill?', 'How will I know which of my classes are not finished?'],
            ],
            'bursars' => [
                'menu' => 'Bursars and accountants', 'icon' => 'wallet', 'drawing' => 'fees',
                'title' => 'Know who has paid, who has not, and what is left',
                'lead' => 'Bills, payments, expenses and salaries kept in one set of books.',
                'moments' => [
                    ['Before resumption', 'Set the bill for each class and term, with discounts for siblings and scholarships already worked in.'],
                    ['When a parent pays', 'Online payments are recorded against the child\'s bill and a receipt is made. Cash and transfers go in the same place.'],
                    ['When a parent needs time', 'Agree an instalment plan and see which parts are due.'],
                    ['On pay day', 'Work out salaries with PAYE, pension, NHF and other deductions. Staff open their own payslips.'],
                ],
                'ask' => ['Which payment company will the school use, and whose account does the money enter?', 'Who may reverse a payment?', 'Do we hold results for unpaid fees?'],
            ],
            'parents' => [
                'menu' => 'Parents', 'icon' => 'users', 'drawing' => 'parent',
                'title' => 'Follow your child\'s school life from your phone',
                'lead' => 'Results, fees, attendance and notices for all your children, under one sign-in.',
                'moments' => [
                    ['On a school day', 'See whether your child was marked present, and read notices from the school.'],
                    ['When fees are due', 'Check the bill and the balance, pay online if your school offers it, and keep the receipt.'],
                    ['When results are ready', 'Open the report card and download it. The school chooses when it is released.'],
                    ['When you want to help', 'Read a plain note on the subjects your child is strong in and the ones to work on.'],
                ],
                'ask' => ['Which phone number does the school have for me?', 'Can I pay online at this school?', 'Who do I call if a payment does not show?'],
            ],
            'students' => [
                'menu' => 'Students', 'icon' => 'graduation-cap', 'drawing' => 'exam',
                'title' => 'Your timetable, lessons, exams and results together',
                'lead' => 'Find out what is next, practise, write your exams and see how you did.',
                'moments' => [
                    ['Before class', 'Open your timetable on your phone and get a reminder before the lesson.'],
                    ['After school', 'Go through lessons, hand in assignments and try the quizzes your teacher has set.'],
                    ['In the exam', 'Write CBT exams on the school\'s computers. Your answers are saved as you go, even if the power fails.'],
                    ['When results come out', 'See your scores and which subjects need more of your time.'],
                ],
                'ask' => ['What is my username, and who do I ask if I forget my password?', 'When are my exams, and in which room?', 'Which lessons and quizzes are open to me now?'],
            ],
        ];
    }
}
