<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Feature;
use App\Models\FeatureGroup;
use App\Models\Guide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\School;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

/**
 * New starting content for sites that are already installed. Each update runs once.
 * It adds what is missing and never changes text that was edited in the admin portal.
 */
class ContentUpdate
{
    private const LATEST = 7;

    public static function run(): bool
    {
        $done = (int) Setting::read('content_version', '1');
        if ($done >= self::LATEST) {
            return false;
        }
        DB::transaction(function () use ($done) {
            if ($done < 2) {
                self::december2026();
            }
            if ($done < 3) {
                self::graduatesGallery();
            }
            if ($done < 4) {
                self::termsDraft();
            }
            if ($done < 5) {
                self::schoolDetails();
            }
            // The schools come from here from now on. Change or empty it in Settings.
            if ($done < 6 && ! Setting::read('console_url')) {
                Setting::put('console_url', 'https://console.viteschools.ng');
            }
            self::guides();
            Setting::put('content_version', (string) self::LATEST);
        });

        return true;
    }

    /** The first help guides, from resources/guides: title, who it is for, summary, then the text. */
    private static function guides(): void
    {
        foreach (glob(resource_path('guides/*.md')) as $file) {
            [$number, $slug] = explode('-', basename($file, '.md'), 2);
            [$title, $who, $summary, $body] = explode("\n", file_get_contents($file), 4);
            Guide::firstOrCreate(['slug' => $slug], ['title' => $title, 'audiences' => explode(' ', $who), 'summary' => $summary, 'body' => trim($body), 'sort' => (int) $number * 10]);
        }
        foreach ([
            ['Can we bring our students in from Excel?', 'Yes. The portal makes a spreadsheet for each class. Fill it in and upload it, and it tells you which rows need fixing.', 200],
            ['What happens if the power goes during a CBT exam?', 'With Offline CBT, answers are saved on the student\'s computer and on the exam server as they write. You can pause everyone\'s clock and carry on when the power is back.', 210],
            ['What if a parent forgets their password?', 'They can reset it with a code sent by SMS if the school has SMS switched on. Otherwise the school gives them a new temporary password.', 220],
        ] as [$question, $answer, $sort]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'sort' => $sort]);
        }
    }

    /** The desktop apps, the phone apps' new names, and the portal features added on 24 and 25 December 2026. */
    private static function december2026(): void
    {
        $oldPhone = "See results and download report cards\nPay school fees and check balances\nFollow attendance, timetable and the school calendar\nMark the register and enter scores (staff)\nOverview and approvals (management)\nUnlock with fingerprint or face";
        $phone = "See results and download report cards\nPay school fees and check balances\nRead school notices, and get reminders before classes and exams\nFollow attendance, timetables and the school calendar\nMark the register and enter scores (staff)\nSee classes not yet marked, score progress and approvals (management)\nOpen pages you have already seen without internet\nUnlock with fingerprint or face";

        $v2 = Product::where('name', 'Vite Schools')->first();
        self::change($v2, ['name' => ['Vite Schools', 'Vite Schools v2'], 'highlights' => [$oldPhone, $phone], 'drawing' => ['parent', 'parent']]);
        if ($v2 && $v2->slug === 'vite-schools') {
            $v2->update(['slug' => 'vite-schools-v2']);
        }
        $v1 = Product::where('name', 'Vite Schools v1')->first();
        self::change($v1, ['summary' => ['The same app for schools that record CA 1, CA 2, CA 3 and an exam score for every subject.', 'The phone app for schools that record CA 1, CA 2, CA 3 and an exam score for every subject. Enter your school\'s address once and sign in.'], 'highlights' => [$oldPhone, $phone], 'drawing' => ['parent', 'teacher'], 'sort' => [30, 20]]);
        self::change($v2, ['sort' => [20, 30]]);

        $points = "Every page of the portal, with its menu at the side and pages in tabs\nPrinting, downloads and notifications on the computer\nOne computer can serve CBT exams to the others over the school's Wi-Fi\nNo internet needed during the exam\nAnswers saved twice: on the student's computer and on the exam server\nPause and resume everyone after a power cut\nResults upload to the portal afterwards";
        $classic = Product::where('name', 'Offline CBT and School Portal')->first();
        if ($classic) {
            self::change($classic, [
                'name' => [$classic->name, 'Viteschool Classic'],
                'slug' => ['offline-cbt-and-school-portal', 'viteschool-classic'],
                'tagline' => ['Exams that carry on when the internet does not', 'The whole portal and Offline CBT in one window'],
                'audience' => ['Invigilators and students in the computer room', 'School offices and computer rooms'],
                'summary' => ['One Windows computer serves the exam over the school\'s Wi-Fi and every other computer writes it. It can also open the school\'s portal in its own window.', 'A computer app for schools that record CA 1, CA 2, CA 3 and an exam score for every subject. Set each computer up for the office, as the exam server, or for students writing exams.'],
                'highlights' => ["No internet needed during the exam\nAnswers saved twice: on the student's computer and on the exam server\nFull screen, with a record of each time a student leaves\nPause and resume everyone after a power cut\nBasic or scientific calculator, set for each exam\nResults upload to the portal afterwards", $points],
                'status' => ['available', 'testing'],
                'drawing' => ['exam', 'office'],
            ]);
        }
        $x = Product::firstOrCreate(['name' => 'Viteschool X'], [
            'kind' => 'desktop', 'status' => 'testing', 'drawing' => 'exam', 'sort' => 50, 'icon' => 'seed/offline-cbt.png',
            'tagline' => 'The same computer app, for GPA and class-by-class assessments',
            'audience' => 'School offices and computer rooms',
            'summary' => 'The whole portal and Offline CBT in one window, for schools whose assessments are set up class by class, with GPA where the school uses it.',
            'highlights' => $points,
        ]);
        Product::firstOrCreate(['name' => 'Viteschool Console'], [
            'kind' => 'portal', 'status' => 'soon', 'drawing' => 'portal', 'sort' => 60, 'is_published' => false,
            'tagline' => 'One place to look after every portal',
            'audience' => 'The Vite Schools team',
            'summary' => 'Switches portal features on and off for each school, and shows each school\'s basic figures.',
            'highlights' => "Turn features on or off for each school\nSee every school that uses the portal\nStudents, active students, gender and growth at a glance",
        ]);

        // Which computer app goes with each school's phone app
        foreach ([[$v1, $classic], [$v2, $x]] as [$mobile, $desktop]) {
            if ($mobile && $desktop) {
                School::where('product_id', $mobile->id)->whereNull('desktop_product_id')->update(['desktop_product_id' => $desktop->id]);
            }
        }

        $m = 'management';
        $t = 'teachers';
        $p = 'parents';
        $s = 'students';
        $new = [
            'Results and report cards' => [
                ['Shared score entry', 'A teacher can ask a colleague to enter scores for a subject. An admin approves every request, and it can end on a set day.', 'user-check', [$t, $m], 15],
                ['Combined subjects', 'Join two or more subjects into one on the report card, such as Home Economics and Agric into Prevocational Studies.', 'git-merge', [$m, $t], 45],
            ],
            'Students and classes' => [
                ['Online admissions', 'Parents apply on the school\'s website. You choose the questions and which are compulsory, applicants get e-mails as their status changes, and one button enrols them.', 'user-plus', [$m, $p], 5],
                ['Exam timetables', 'Publish exam dates, rooms and invigilators, so students and teachers each see their own papers.', 'calendar-days', [$m, $t, $s, $p], 32],
                ['Lesson cover', 'When a teacher is away, give the lesson to someone else for the day without changing the timetable.', 'refresh-cw', [$m, $t], 34],
            ],
            'Parents and communication' => [
                ['Reminders', 'Teachers are reminded before each class, and everyone before an exam paper, on their own phone.', 'alarm-clock', [$t, $s, $p], 25],
            ],
            'Control and safety' => [
                ['Search everything', 'Find a student, applicant, member of staff, class or page from one box, and filter long lists as you type.', 'search', [$m], 15],
            ],
        ];
        foreach ($new as $name => $features) {
            $group = FeatureGroup::where('name', $name)->first();
            foreach ($group ? $features : [] as [$title, $body, $icon, $who, $sort]) {
                Feature::firstOrCreate(['title' => $title], ['feature_group_id' => $group->id, 'body' => $body, 'icon' => $icon, 'audiences' => $who, 'sort' => $sort, 'is_new' => true]);
            }
        }
        self::change(Feature::where('title', 'Timetables')->first(), ['body' => ['Class, teacher and exam timetables that everyone can open on their phone.', 'Build class and teacher timetables, publish them, and let everyone open theirs on a phone.']]);
        self::change(Feature::where('title', 'School website')->first(), ['body' => ['Each portal includes a public website with news, gallery, admissions, yearbook and alumni pages.', 'A public website with news, gallery, admissions, yearbook and alumni pages, and staff profiles taken from the portal.']]);

        self::change(Faq::where('question', 'Which app should I install?')->first(), ['answer' => ['It depends on how your school records scores. Find your school on the Schools page and it will show the right app. If you install the wrong one, it tells you which app to use when you enter your school\'s address.', 'It depends on how your school records scores. Find your school on the Schools page and it will show the right phone app and computer app. If you install the wrong one, it tells you which to use when you enter your school\'s address.']]);
        Faq::firstOrCreate(['question' => 'Can parents apply for admission online?'], ['sort' => 45, 'answer' => 'Yes. The application form sits on the school\'s website and the school decides what it asks. Applicants are e-mailed as their application moves along.']);

        Post::firstOrCreate(['title' => 'What is new in December 2026'], [
            'summary' => 'Online admissions, exam timetables, reminders and two computer apps.',
            'published_on' => '2026-12-25', 'is_published' => false,
            'body' => "## In the portal\n\n- **Online admissions:** parents apply on the school's website, and you follow each application to enrolment.\n- **Exam timetables and lesson cover:** publish exam papers, and hand a lesson to another teacher for a day.\n- **Shared score entry:** a teacher can ask a colleague to enter scores, with an admin's approval.\n- **Combined subjects:** join subjects into one on the report card.\n- **Search:** find people and pages from one box.\n\n## In the phone apps\n\n- School notices, and reminders before classes and exams.\n- Pages you have already seen open without internet.\n- A new design in your school's own colours.\n\n## On computers\n\nViteschool Classic and Viteschool X bring the whole portal and Offline CBT into one window. Both are being tested.",
        ]);
    }

    /** The graduates gallery on the schools' own websites. */
    private static function graduatesGallery(): void
    {
        $group = FeatureGroup::where('name', 'Students and classes')->first();
        if ($group) {
            Feature::firstOrCreate(['title' => 'Graduates gallery'], [
                'feature_group_id' => $group->id, 'icon' => 'graduation-cap', 'sort' => 45, 'is_new' => true, 'audiences' => ['management', 'parents', 'students'],
                'body' => 'Show each graduating set as a photo gallery on the school\'s website, searchable by name, class and year. Nothing is public until the school switches a set on.',
            ]);
        }
        $post = Post::where('title', 'What is new in December 2026')->where('is_published', false)->first();
        $line = '- **Search:** find people and pages from one box.';
        if ($post && ! str_contains($post->body, 'Graduates gallery')) {
            $post->update(['body' => str_replace($line, $line."\n- **Graduates gallery:** show each graduating set on the school's website, searchable by name, class and year.", $post->body)]);
        }
    }

    /** A terms page to check and publish. It stays hidden until someone shows it in the admin portal. */
    private static function termsDraft(): void
    {
        Page::firstOrCreate(['slug' => 'terms'], ['title' => 'Terms of use', 'is_published' => false, 'body' => <<<'MD'
This is a draft. Read it, correct it and have it checked before you show it.

## About these terms

These terms cover this website, which is run by [Qudroid Systems](https://qudroids.com/). A school's use of its portal is covered by its own agreement with us.

## Using this website

Use the website lawfully. Do not try to break into it, overload it or send false enquiries.

## School portals

Each school gives out its own logins and decides who can use its portal. Keep your password private, and ask your school if you cannot sign in or if a record is wrong.

## Apps and downloads

Install our apps only from the links on this website or from your school. Apps marked "In testing" may change and may have faults.

## Testimonials

When you send a testimonial, you confirm that it is true and that we may show it with the name, role and photo you provide. Contact us to have it removed.

## Names, logos and content

School names and logos belong to the schools. The other words, pictures and software on this website belong to Qudroid Systems or are used with permission.

## Other websites

We link to school portals and other websites. Their owners are responsible for what they show.

## Changes and questions

We may update these terms, and the current version will be on this page. [Contact us](/contact) with any question.
MD]);
    }

    /** Logos and contact details, as each school shows them on its own website in January 2027. */
    private static function schoolDetails(): void
    {
        $details = [
            'Topclass College' => [
                'logo' => 'seed/schools/topclass-college.png', 'motto' => 'Developing the total child', 'location' => 'Ondo',
                'address' => '39, Okegbala Street, Ondo', 'phone' => '08067706684', 'email' => 'info@topclasscollege.ng', 'website_url' => 'https://topclasscollege.ng',
            ],
            'CSS Kabba' => [
                'logo' => 'seed/schools/css-kabba.png', 'motto' => 'Knowledge and virtue',
                'address' => 'No. 1, Claret Avenue, Iludun Quarters, Olle Road, Kabba, Kogi State', 'phone' => '08039257337', 'email' => 'claretsecschools@yahoo.com', 'website_url' => 'https://csskabba.ng',
            ],
        ];
        foreach ($details as $name => $fields) {
            if ($school = School::where('name', $name)->first()) {
                // Only fills what is still empty.
                $school->update(array_filter($fields, fn ($field) => blank($school->$field), ARRAY_FILTER_USE_KEY));
            }
        }
    }

    /** Sets each field to its new value only where it still holds the old one. */
    private static function change(?object $record, array $fields): void
    {
        if (! $record) {
            return;
        }
        foreach ($fields as $field => [$old, $new]) {
            // Line endings differ once a text has been saved from the admin form.
            if (str_replace("\r\n", "\n", (string) $record->$field) === (string) $old) {
                $record->$field = $new;
            }
        }
        $record->save();
    }
}
