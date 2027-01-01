<?php

namespace App\Admin;

use App\Models;
use App\Support\Icons;

/**
 * Everything the admin portal can list, add, edit and delete.
 *
 * One entry per kind of record: its model, the list columns, and the form fields.
 * To add a field, add the column in a migration and a line here.
 *
 * Field types: text, textarea, markdown, number, date, url, checkbox, select, checks, image, installer, password.
 */
class Registry
{
    public static function all(): array
    {
        $published = ['type' => 'checkbox', 'label' => 'Show on the website', 'default' => true];
        $sort = ['type' => 'number', 'label' => 'Order', 'help' => 'Smaller numbers come first.', 'default' => 0, 'rules' => 'nullable|integer|min:0|max:9999', 'half' => true];

        return [
            'schools' => [
                'model' => Models\School::class, 'one' => 'school', 'many' => 'Schools', 'icon' => 'school',
                'intro' => 'Schools shown on the website. Each one has its own private link for sending a testimonial.',
                'title' => 'name', 'columns' => ['location' => 'Location', 'product.name' => 'Phone app', 'desktopProduct.name' => 'Computer app'], 'with' => ['product', 'desktopProduct'], 'search' => ['name', 'location'],
                'public' => fn ($r) => route('school', $r->slug),
                'fields' => [
                    'name' => ['label' => 'School name', 'rules' => 'required|string|max:255'],
                    'motto' => ['label' => 'Motto'],
                    'location' => ['label' => 'Town and state', 'half' => true],
                    'since' => ['label' => 'With us since', 'help' => 'For example 2024 or September 2024.', 'rules' => 'nullable|string|max:40', 'half' => true],
                    'logo' => ['type' => 'image', 'label' => 'Logo', 'half' => true],
                    'photo' => ['type' => 'image', 'label' => 'Photo of the school', 'half' => true],
                    'portal_url' => ['type' => 'url', 'label' => 'Portal address', 'help' => 'Parents use this to find their login page.', 'half' => true],
                    'website_url' => ['type' => 'url', 'label' => 'School website', 'half' => true],
                    'address' => ['label' => 'Street address'],
                    'phone' => ['label' => 'School phone', 'rules' => 'nullable|string|max:80', 'half' => true],
                    'email' => ['label' => 'School email', 'rules' => 'nullable|email|max:255', 'half' => true],
                    'product_id' => ['type' => 'select', 'label' => 'Phone app this school uses', 'options' => fn () => Models\Product::where('kind', 'mobile')->sorted()->pluck('name', 'id')->all(), 'empty' => 'Not set', 'rules' => 'nullable|exists:products,id', 'half' => true],
                    'desktop_product_id' => ['type' => 'select', 'label' => 'Computer app this school uses', 'options' => fn () => Models\Product::where('kind', 'desktop')->sorted()->pluck('name', 'id')->all(), 'empty' => 'Not set', 'rules' => 'nullable|exists:products,id', 'half' => true],
                    'uses' => ['label' => 'What they use', 'help' => 'For example: Results, online fees, offline CBT.'],
                    'story' => ['type' => 'markdown', 'label' => 'Their story', 'help' => 'Optional. Shown on the school\'s own page.'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'testimonials' => [
                'model' => Models\Testimonial::class, 'one' => 'testimonial', 'many' => 'Testimonials', 'icon' => 'message-square-quote',
                'intro' => 'Words from schools. Ones sent through a school\'s link stay hidden until you show them.',
                'title' => 'person', 'columns' => ['school.name' => 'School', 'quote' => 'What they said'], 'with' => ['school'], 'search' => ['person', 'quote'],
                'fields' => [
                    'school_id' => ['type' => 'select', 'label' => 'School', 'options' => fn () => Models\School::orderBy('name')->pluck('name', 'id')->all(), 'rules' => 'required|exists:schools,id'],
                    'person' => ['label' => 'Name', 'rules' => 'required|string|max:255', 'half' => true],
                    'role' => ['label' => 'Role', 'help' => 'For example Principal or Parent.', 'half' => true],
                    'quote' => ['type' => 'textarea', 'label' => 'What they said', 'rules' => 'required|string|max:2000'],
                    'rating' => ['type' => 'select', 'label' => 'Rating', 'options' => fn () => [5 => '5 of 5', 4 => '4 of 5', 3 => '3 of 5', 2 => '2 of 5', 1 => '1 of 5'], 'empty' => 'No rating', 'rules' => 'nullable|integer|between:1,5', 'half' => true],
                    'video_url' => ['type' => 'url', 'label' => 'Video link', 'half' => true],
                    'photo' => ['type' => 'image', 'label' => 'Photo of the person'],
                    'sort' => $sort,
                    'is_featured' => ['type' => 'checkbox', 'label' => 'Put first on the home page', 'default' => false],
                    'is_published' => ['default' => false] + $published,
                ],
            ],
            'products' => [
                'model' => Models\Product::class, 'one' => 'app', 'many' => 'Apps', 'icon' => 'smartphone',
                'intro' => 'The portal and the apps. Add installers under Downloads and pictures under Screenshots.',
                'title' => 'name', 'columns' => ['tagline' => 'Tagline', 'status' => 'Stage'], 'search' => ['name', 'tagline'],
                'public' => fn ($r) => route('app', $r->slug),
                'fields' => [
                    'name' => ['label' => 'Name', 'rules' => 'required|string|max:255', 'half' => true],
                    'kind' => ['type' => 'select', 'label' => 'Kind', 'options' => fn () => ['portal' => 'Web portal', 'mobile' => 'Phone app', 'desktop' => 'Computer app'], 'rules' => 'required|in:portal,mobile,desktop', 'half' => true],
                    'status' => ['type' => 'select', 'label' => 'Stage', 'help' => 'In testing and Coming soon appear as a label beside the name. Coming soon also hides the download buttons.', 'options' => fn () => Models\Product::STATUSES, 'rules' => 'required|in:available,testing,soon', 'default' => 'available', 'half' => true],
                    'drawing' => ['type' => 'select', 'label' => 'Drawn picture', 'help' => 'Shown until this app has a screenshot.', 'options' => fn () => Models\Product::DRAWINGS, 'rules' => 'required|in:'.implode(',', array_keys(Models\Product::DRAWINGS)), 'default' => 'parent', 'half' => true],
                    'tagline' => ['label' => 'Tagline'],
                    'audience' => ['label' => 'Who it is for'],
                    'summary' => ['type' => 'textarea', 'label' => 'Short description', 'rules' => 'nullable|string|max:1000'],
                    'highlights' => ['type' => 'textarea', 'label' => 'What it does', 'help' => 'One point per line.', 'rules' => 'nullable|string|max:4000'],
                    'body' => ['type' => 'markdown', 'label' => 'More details'],
                    'icon' => ['type' => 'image', 'label' => 'App icon'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'downloads' => [
                'model' => Models\Download::class, 'one' => 'download', 'many' => 'Downloads', 'icon' => 'download',
                'intro' => 'Where people get each app: a store link, a file link, or a file uploaded in the website\'s own admin.',
                'title' => 'product.name', 'columns' => ['platform' => 'Platform', 'version' => 'Version', 'hits' => 'Downloads'], 'with' => ['product'], 'search' => ['version', 'platform'],
                'fields' => [
                    'product_id' => ['type' => 'select', 'label' => 'App', 'options' => fn () => Models\Product::sorted()->pluck('name', 'id')->all(), 'rules' => 'required|exists:products,id', 'half' => true],
                    'platform' => ['type' => 'select', 'label' => 'Platform', 'options' => fn () => Models\Download::PLATFORMS, 'rules' => 'required|in:'.implode(',', array_keys(Models\Download::PLATFORMS)), 'half' => true],
                    'version' => ['label' => 'Version', 'rules' => 'nullable|string|max:40', 'half' => true],
                    'sort' => $sort,
                    'url' => ['type' => 'url', 'label' => 'Link', 'help' => 'Play Store, App Store or a file link. Used when no file is uploaded.'],
                    'file' => ['type' => 'installer', 'label' => 'Or upload the file', 'help' => 'APK, EXE, MSI, DMG, PKG or ZIP.'],
                    'notes' => ['type' => 'textarea', 'label' => 'What is new', 'rules' => 'nullable|string|max:2000'],
                    'is_published' => $published,
                ],
            ],
            'screenshots' => [
                'model' => Models\Screenshot::class, 'one' => 'screenshot', 'many' => 'Screenshots', 'icon' => 'image',
                'intro' => 'Real pictures of each app. Until an app has some, its page shows a drawn example.',
                'title' => 'product.name', 'columns' => ['image' => 'Picture', 'caption' => 'Caption'], 'with' => ['product'], 'search' => ['caption'],
                'fields' => [
                    'product_id' => ['type' => 'select', 'label' => 'App', 'options' => fn () => Models\Product::sorted()->pluck('name', 'id')->all(), 'rules' => 'required|exists:products,id'],
                    'image' => ['type' => 'image', 'label' => 'Picture', 'required' => true],
                    'caption' => ['label' => 'Caption'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'features' => [
                'model' => Models\Feature::class, 'one' => 'feature', 'many' => 'Features', 'icon' => 'list-checks',
                'intro' => 'What the portal and apps can do.',
                'title' => 'title', 'columns' => ['group.name' => 'Section'], 'with' => ['group'], 'search' => ['title', 'body'], 'order' => ['feature_group_id', 'sort', 'id'],
                'fields' => [
                    'title' => ['label' => 'Title', 'rules' => 'required|string|max:255'],
                    'feature_group_id' => ['type' => 'select', 'label' => 'Section', 'options' => fn () => Models\FeatureGroup::sorted()->pluck('name', 'id')->all(), 'rules' => 'required|exists:feature_groups,id', 'half' => true],
                    'icon' => ['type' => 'select', 'label' => 'Icon', 'options' => fn () => array_combine(Icons::names(), array_map(fn ($n) => ucfirst(str_replace('-', ' ', $n)), Icons::names())), 'rules' => 'required|string|max:40', 'half' => true],
                    'body' => ['type' => 'textarea', 'label' => 'Description', 'rules' => 'nullable|string|max:1000'],
                    'audiences' => ['type' => 'checks', 'label' => 'Who uses it', 'options' => fn () => Models\Feature::AUDIENCES],
                    'is_new' => ['type' => 'checkbox', 'label' => 'Mark as new', 'default' => false],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'feature-groups' => [
                'model' => Models\FeatureGroup::class, 'one' => 'section', 'many' => 'Feature sections', 'icon' => 'layers',
                'intro' => 'The headings that features sit under.',
                'title' => 'name', 'columns' => ['summary' => 'Summary'], 'search' => ['name'],
                'fields' => [
                    'name' => ['label' => 'Name', 'rules' => 'required|string|max:255'],
                    'summary' => ['type' => 'textarea', 'label' => 'Summary', 'rules' => 'nullable|string|max:500'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'plans' => [
                'model' => Models\Plan::class, 'one' => 'plan', 'many' => 'Pricing', 'icon' => 'tag',
                'intro' => 'The pricing page appears on the website once a plan is shown.',
                'title' => 'name', 'columns' => ['price' => 'Price', 'period' => 'Per'], 'search' => ['name'],
                'fields' => [
                    'name' => ['label' => 'Name', 'rules' => 'required|string|max:255'],
                    'price' => ['label' => 'Price', 'help' => 'For example ₦50,000. This is a public price, not one school\'s own charge. Leave empty for "Ask us".', 'half' => true],
                    'period' => ['label' => 'Per', 'help' => 'For example per term.', 'half' => true],
                    'summary' => ['label' => 'Who it suits'],
                    'includes' => ['type' => 'textarea', 'label' => 'What is included', 'help' => 'One point per line.', 'rules' => 'nullable|string|max:4000'],
                    'is_highlighted' => ['type' => 'checkbox', 'label' => 'Mark as most popular', 'default' => false],
                    'sort' => $sort, 'is_published' => ['default' => false] + $published,
                ],
            ],
            'posts' => [
                'model' => Models\Post::class, 'one' => 'post', 'many' => 'News', 'icon' => 'newspaper',
                'intro' => 'Product updates and announcements. The News page appears once a post is shown.',
                'title' => 'title', 'columns' => ['published_on' => 'Date'], 'search' => ['title', 'body'],
                'public' => fn ($r) => route('post', $r->slug),
                'fields' => [
                    'title' => ['label' => 'Title', 'rules' => 'required|string|max:255'],
                    'summary' => ['type' => 'textarea', 'label' => 'Summary', 'rules' => 'nullable|string|max:500'],
                    'body' => ['type' => 'markdown', 'label' => 'Text', 'rules' => 'required|string|max:60000'],
                    'image' => ['type' => 'image', 'label' => 'Picture'],
                    'published_on' => ['type' => 'date', 'label' => 'Date', 'help' => 'A future date keeps the post hidden until that day.', 'default' => fn () => today()->toDateString()],
                    'is_published' => ['default' => false] + $published,
                ],
            ],
            'faqs' => [
                'model' => Models\Faq::class, 'one' => 'question', 'many' => 'Questions', 'icon' => 'circle-help',
                'intro' => 'Common questions on the home and contact pages.',
                'title' => 'question', 'columns' => [], 'search' => ['question', 'answer'],
                'fields' => [
                    'question' => ['label' => 'Question', 'rules' => 'required|string|max:255'],
                    'answer' => ['type' => 'textarea', 'label' => 'Answer', 'rules' => 'required|string|max:3000'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'guides' => [
                'model' => Models\Guide::class, 'one' => 'guide', 'many' => 'Help guides', 'icon' => 'book-open',
                'intro' => 'Step-by-step help on the Help page.',
                'title' => 'title', 'columns' => ['summary' => 'Summary'], 'search' => ['title', 'summary', 'body'],
                'public' => fn ($r) => route('guide', $r->slug),
                'fields' => [
                    'title' => ['label' => 'Title', 'rules' => 'required|string|max:255'],
                    'summary' => ['label' => 'Summary', 'help' => 'One line, shown in the list.'],
                    'audiences' => ['type' => 'checks', 'label' => 'Who it is for', 'options' => fn () => Models\Feature::AUDIENCES],
                    'body' => ['type' => 'markdown', 'label' => 'Text', 'rules' => 'required|string|max:60000'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'team' => [
                'model' => Models\TeamMember::class, 'one' => 'person', 'many' => 'Team', 'icon' => 'user-round',
                'intro' => 'People shown on the About page. The section stays hidden until someone is added. Ask each person before you show their photo.',
                'title' => 'name', 'columns' => ['role' => 'Role'], 'search' => ['name', 'role'],
                'fields' => [
                    'name' => ['label' => 'Name', 'rules' => 'required|string|max:255', 'half' => true],
                    'role' => ['label' => 'Role', 'help' => 'For example Founder or School support.', 'half' => true],
                    'photo' => ['type' => 'image', 'label' => 'Photo'],
                    'bio' => ['type' => 'textarea', 'label' => 'A few words about them', 'rules' => 'nullable|string|max:600'],
                    'sort' => $sort, 'is_published' => $published,
                ],
            ],
            'pages' => [
                'model' => Models\Page::class, 'one' => 'page', 'many' => 'Pages', 'icon' => 'file-text',
                'intro' => 'Extra pages such as About us and Privacy policy. Shown pages are linked at the bottom of the site.',
                'title' => 'title', 'columns' => ['slug' => 'Address'], 'search' => ['title'],
                'public' => fn ($r) => route('page', $r->slug),
                'fields' => [
                    'title' => ['label' => 'Title', 'rules' => 'required|string|max:255'],
                    'body' => ['type' => 'markdown', 'label' => 'Text', 'rules' => 'required|string|max:60000'],
                    'is_published' => ['default' => false] + $published,
                ],
            ],
            'users' => [
                'model' => Models\User::class, 'one' => 'admin', 'many' => 'Admins', 'icon' => 'users', 'owner' => true,
                'intro' => 'People who can sign in to this admin portal.',
                'title' => 'name', 'columns' => ['email' => 'Email', 'role' => 'Role', 'last_login_at' => 'Last sign-in'], 'search' => ['name', 'email'], 'order' => ['name'], 'switch' => 'is_active',
                'fields' => [
                    'name' => ['label' => 'Name', 'rules' => 'required|string|max:255', 'half' => true],
                    'email' => ['label' => 'Email', 'rules' => 'required|email|max:255', 'unique' => true, 'half' => true],
                    'role' => ['type' => 'select', 'label' => 'Role', 'options' => fn () => Models\User::ROLES, 'rules' => 'required|in:owner,editor', 'default' => 'editor'],
                    'password' => ['type' => 'password', 'label' => 'Password', 'help' => 'At least 10 characters.'],
                    'is_active' => ['type' => 'checkbox', 'label' => 'Can sign in', 'default' => true],
                ],
            ],
        ];
    }

    public static function find(string $key): array
    {
        $all = self::all();
        abort_unless(isset($all[$key]), 404);

        return $all[$key] + ['key' => $key, 'switch' => 'is_published'];
    }

    /** Settings the owner can change, by section. */
    public static function settings(): array
    {
        return [
            'Contact details' => [
                'phone' => ['label' => 'Phone'],
                'whatsapp' => ['label' => 'WhatsApp number', 'help' => 'For example 08012345678 or 2348012345678. Leave empty to hide the WhatsApp links.'],
                'email' => ['label' => 'Support email', 'rules' => 'nullable|email|max:255'],
                'address' => ['label' => 'Office address'],
                'hours' => ['label' => 'Opening hours'],
            ],
            'Company' => [
                'company_story' => ['type' => 'markdown', 'label' => 'Company story', 'help' => 'How the company began, who it serves and what it cares about. Shown on the About page. Leave empty to hide it.', 'rules' => 'nullable|string|max:20000'],
            ],
            'Home page' => [
                'hero_title' => ['label' => 'Headline'],
                'hero_text' => ['type' => 'textarea', 'label' => 'Text under the headline'],
                'notice' => ['label' => 'Notice bar', 'help' => 'A short line across the top of every page. Leave empty to hide it.'],
            ],
            'Enquiries' => [
                'notify_email' => ['label' => 'Send new enquiries to', 'help' => 'Needs the mail settings in the .env file. Enquiries are always saved here as well.', 'rules' => 'nullable|email|max:255'],
            ],
            'Console' => [
                'console_url' => ['type' => 'url', 'label' => 'Console address', 'help' => 'When the console is running, put its address here. The website then shows only the schools registered there, and a link to it appears in this menu. The address itself never shows on the website.'],
            ],
            'Search engines' => [
                'meta_description' => ['type' => 'textarea', 'label' => 'Description of the site', 'help' => 'About 150 characters, shown under the site name in Google.'],
            ],
            'Social media' => [
                'facebook' => ['type' => 'url', 'label' => 'Facebook'],
                'instagram' => ['type' => 'url', 'label' => 'Instagram'],
                'x' => ['type' => 'url', 'label' => 'X'],
                'linkedin' => ['type' => 'url', 'label' => 'LinkedIn'],
                'youtube' => ['type' => 'url', 'label' => 'YouTube'],
            ],
        ];
    }

    public static function settingRules(): array
    {
        $rules = [];
        foreach (self::settings() as $fields) {
            foreach ($fields as $name => $f) {
                $rules[$name] = $f['rules'] ?? match ($f['type'] ?? 'text') {
                    'url' => 'nullable|url:http,https|max:255',
                    'textarea' => 'nullable|string|max:1000',
                    default => 'nullable|string|max:255',
                };
            }
        }

        return $rules;
    }
}
