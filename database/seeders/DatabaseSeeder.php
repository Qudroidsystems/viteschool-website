<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FeatureGroup;
use App\Models\Page;
use App\Models\Product;
use App\Models\School;
use App\Models\Setting;
use App\Support\ContentUpdate;
use Illuminate\Database\Seeder;

/** Starting content, brought up to date by App\Support\ContentUpdate. Everything here can be changed in the admin portal. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'phone' => '+234 905 752 2004', // the Qudroid Systems number printed on the portals' report cards
            'hero_title' => 'Run the whole school from one portal',
            'hero_text' => 'Results, fees, attendance, CBT exams, payroll and parent messages in one place, with apps for the people who use them every day.',
            'meta_description' => 'Vite Schools is a school portal with phone and computer apps for results, fees, attendance, CBT exams, payroll and parents.',
        ] as $k => $v) {
            Setting::put($k, $v);
        }

        $this->features();
        $apps = $this->products();
        $this->schools($apps);

        foreach ([
            ['Who can use the app?', 'Parents, students and staff of a school that uses Vite Schools. The school gives out the logins. Parents sign in with the phone number the school has on record and see only their own children.'],
            ['Which app should I install?', 'It depends on how your school records scores. Find your school on the Schools page and it will show the right app. If you install the wrong one, it tells you which app to use when you enter your school\'s address.'],
            ['Can we run CBT exams without internet?', 'Yes. One computer downloads the exam before the day and serves it over the school\'s Wi-Fi. Internet is only needed before the exam and afterwards, to upload the results.'],
            ['How do parents pay fees online?', 'Parents pay from the portal or the app through Paystack or OPay. The payment is recorded against the child\'s bill.'],
            ['Can we choose what parents see on results?', 'Yes. The school sets which totals, averages, positions and comments appear, and can hold results until fees are cleared.'],
            ['Is each school\'s data separate?', 'Yes. Every school has its own portal at its own web address, and the apps connect only to the school you choose.'],
        ] as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort' => ($i + 1) * 10]);
        }

        Page::create(['title' => 'About us', 'slug' => 'about', 'is_published' => true, 'body' => "Vite Schools is built by [Qudroid Systems](https://qudroids.com/).\n\nWe make one system for the work a school repeats every term: registering students, recording scores, producing report cards, collecting fees, paying staff and keeping parents informed. Each school gets its own portal at its own web address, and phone and computer apps that connect to it.\n\nTo see it with your own classes and grading, [ask for a demo](/contact)."]);
        Page::create(['title' => 'Privacy policy', 'slug' => 'privacy', 'is_published' => false, 'body' => "This is a draft. Read it, correct it and have it checked before you show it.\n\n## What this website collects\n\nWhen you ask for a demo or send a message, we keep the name, phone number, email address, school and message you enter, so that we can reply. When a school sends a testimonial, we keep the name, role, words and photo provided, and show them only with permission.\n\n## School portals and apps\n\nStudent, parent and staff records belong to the school and are kept on that school's own portal. Ask the school about the records it holds.\n\n## Your choices\n\nContact us to see, correct or delete what we hold about you."]);

        ContentUpdate::run();
    }

    private function features(): void
    {
        $m = 'management';
        $t = 'teachers';
        $b = 'bursars';
        $p = 'parents';
        $s = 'students';

        $groups = [
            ['Results and report cards', 'From the first CA score to the printed report card.', [
                ['Score sheets', 'Teachers enter CA and exam scores in the portal or the app. Totals, grades and positions work themselves out.', 'table-2', [$t]],
                ['Class broadsheets', 'See every student and subject in a class on one sheet, with totals, averages and positions.', 'chart-column', [$m, $t]],
                ['Result vetting', 'Assign teachers to check each subject\'s scores before results go out.', 'clipboard-check', [$m, $t]],
                ['Report cards', 'Print a whole class at once, or let families download the PDF. You choose what they see.', 'file-badge', [$m, $p, $s]],
                ['Class teacher and principal comments', 'Write comments beside each student\'s scores, on a computer or a phone.', 'message-square-text', [$m, $t]],
                ['Mock exams', 'Mock scores, vetting and reports kept separate from the term\'s results.', 'pencil-line', [$t, $s]],
                ['Transcripts and certificates', 'Produce transcripts, certificates and testimonials from the records you already hold.', 'award', [$m, $s]],
            ]],
            ['CBT exams', 'Computer-based tests, online or on the school\'s own Wi-Fi.', [
                ['Online CBT', 'Set questions, open the exam and let students write on any computer or phone. Marking is automatic.', 'monitor-check', [$t, $s]],
                ['Offline CBT', 'Run the exam over the school\'s Wi-Fi with no internet, then upload the results afterwards.', 'wifi-off', [$m, $t, $s]],
                ['Live invigilation', 'Watch who is writing, how many questions they have answered and the time left. Pause everyone if the power goes.', 'eye', [$t]],
                ['Shuffled questions', 'Each student gets the questions and options in a different order.', 'refresh-cw', [$t]],
                ['Paper exams', 'Prepare and vet written exam papers in the same place.', 'printer', [$t, $m]],
            ]],
            ['Fees and accounts', 'Know who has paid, who owes, and where the money went.', [
                ['School bills', 'Set bills by class and term. Every payment updates the student\'s balance.', 'receipt', [$b, $m]],
                ['Online payment', 'Parents pay by Paystack or OPay from the portal or the app and get a receipt.', 'credit-card', [$p, $b]],
                ['Instalments, discounts and scholarships', 'Agree payment plans, group siblings and apply discounts without a separate notebook.', 'percent', [$b, $p]],
                ['Results held for unpaid fees', 'Choose to hold a result until the bill is cleared.', 'wallet', [$b, $m]],
                ['Expenses and accounting', 'Record expenses, budgets, purchases and assets, and read the reports.', 'calculator', [$b, $m]],
            ]],
            ['Staff and payroll', 'Everything from the duty register to the payslip.', [
                ['Payroll', 'Work out salaries with PAYE, pension, NHF and other deductions, and pay staff.', 'banknote', [$b, $m]],
                ['Payslips and loans', 'Staff see their own payslips, loans and cooperative savings.', 'file-text', [$t]],
                ['Leave', 'Staff ask for leave, managers approve it, and everyone can see who is away.', 'calendar-x', [$t, $m]],
                ['Appraisals', 'Review staff performance with a record of each appraisal.', 'star', [$m, $t]],
            ]],
            ['Students and classes', 'One record for each student, from admission to alumni.', [
                ['Student records', 'Biodata, photo, class history, siblings and parents in one profile.', 'user-round', [$m]],
                ['Attendance', 'Teachers mark the register in the portal or the app, and families can see it.', 'calendar-days', [$t, $p, $s]],
                ['Timetables', 'Class, teacher and exam timetables that everyone can open on their phone.', 'clock', [$t, $s, $p]],
                ['Promotion', 'Move students to the next class using the rules your school sets.', 'graduation-cap', [$m]],
                ['Houses, clubs and sports', 'Keep houses, club members and sports results together.', 'trophy', [$t, $s]],
            ]],
            ['Teaching and learning', 'Lessons and practice between classes.', [
                ['E-learning', 'Courses with lessons, assignments, quizzes and discussions, marked in the same portal.', 'book-open', [$t, $s]],
                ['Curriculum and lesson notes', 'Plan topics for the term, submit lesson notes and confirm what has been taught.', 'clipboard-list', [$t, $m]],
                ['Learning guidance', 'A plain report on a student\'s strengths and the subjects to work on, drawn from their own results.', 'sparkles', [$p, $s]],
            ]],
            ['Parents and communication', 'Fewer calls to the office.', [
                ['Parent accounts', 'Parents see all their children in one place: results, fees, attendance and teachers.', 'users', [$p]],
                ['Messages', 'Send SMS, WhatsApp and email to parents, including automatic ones such as payment receipts.', 'messages-square', [$m, $b, $p]],
                ['Notices and calendar', 'Post notices to the people they concern and share the school calendar.', 'bell', [$m, $t, $p, $s]],
                ['School website', 'Each portal includes a public website with news, gallery, admissions, yearbook and alumni pages.', 'globe', [$m]],
            ]],
            ['Control and safety', 'You decide who can see and change what.', [
                ['Roles and permissions', 'Give each member of staff only the pages they need.', 'shield-check', [$m]],
                ['Staff and student logins', 'Create usernames in bulk and print login slips to hand out.', 'key-round', [$m]],
                ['Switch modules on and off', 'Turn on only the parts your school uses.', 'settings', [$m]],
                ['Backups', 'Back up the portal\'s database from the admin pages.', 'database', [$m]],
            ]],
        ];

        foreach ($groups as $i => [$name, $summary, $features]) {
            $group = FeatureGroup::create(['name' => $name, 'summary' => $summary, 'sort' => ($i + 1) * 10]);
            foreach ($features as $j => [$title, $body, $icon, $who]) {
                $group->features()->create(['title' => $title, 'body' => $body, 'icon' => $icon, 'audiences' => $who, 'sort' => ($j + 1) * 10]);
            }
        }
    }

    private function products(): array
    {
        $phone = "See results and download report cards\nPay school fees and check balances\nFollow attendance, timetable and the school calendar\nMark the register and enter scores (staff)\nOverview and approvals (management)\nUnlock with fingerprint or face";
        $data = [
            ['School portal', 'portal', 'The full system, in any web browser', 'Management, teachers, bursars, parents and students',
                'Each school has its own portal at its own web address. This is where everything is set up and recorded, and the apps connect to it.',
                "Results, fees, attendance, payroll and CBT in one place\nA different view for each role\nThe school's own name, logo and web address\nA public school website included\nWorks on a computer, tablet or phone", null],
            ['Vite Schools', 'mobile', 'The school in your pocket', 'Parents, students, staff and management',
                'For schools whose assessments are set up class by class, with GPA where the school uses it. Enter your school\'s address once and sign in.',
                $phone, 'seed/vite-schools.png'],
            ['Vite Schools v1', 'mobile', 'For CA 1, CA 2, CA 3 and Exam schools', 'Parents, students, staff and management',
                'The same app for schools that record CA 1, CA 2, CA 3 and an exam score for every subject.',
                $phone, 'seed/vite-schools.png'],
            ['Offline CBT and School Portal', 'desktop', 'Exams that carry on when the internet does not', 'Invigilators and students in the computer room',
                'One Windows computer serves the exam over the school\'s Wi-Fi and every other computer writes it. It can also open the school\'s portal in its own window.',
                "No internet needed during the exam\nAnswers saved twice: on the student's computer and on the exam server\nFull screen, with a record of each time a student leaves\nPause and resume everyone after a power cut\nBasic or scientific calculator, set for each exam\nResults upload to the portal afterwards", 'seed/offline-cbt.png'],
        ];
        $made = [];
        foreach ($data as $i => [$name, $kind, $tagline, $audience, $summary, $highlights, $icon]) {
            $made[$name] = Product::create(compact('name', 'kind', 'tagline', 'audience', 'summary', 'highlights', 'icon') + ['sort' => ($i + 1) * 10, 'drawing' => ['portal' => 'portal', 'mobile' => 'parent', 'desktop' => 'exam'][$kind]]);
        }

        return $made;
    }

    private function schools(array $apps): void
    {
        foreach ([
            ['Topclass College', null, 'https://portal.topclasscollege.ng', 'Vite Schools v1'],
            ['CSS Kabba', 'Kabba, Kogi State', 'https://portal.csskabba.ng', 'Vite Schools'],
            ['Trinity Comprehensive International School', 'Ondo', 'https://portal.trinitycomprehensiveintlschoolondo.ng', 'Vite Schools v1'],
        ] as $i => [$name, $location, $portal, $app]) {
            School::create(['name' => $name, 'location' => $location, 'portal_url' => $portal, 'product_id' => $apps[$app]->id, 'sort' => ($i + 1) * 10]);
        }
    }
}
