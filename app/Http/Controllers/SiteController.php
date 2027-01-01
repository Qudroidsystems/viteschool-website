<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\FeatureGroup;
use App\Models\Guide;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Post;
use App\Models\Product;
use App\Models\School;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\ConsoleSchools;
use App\Support\Roles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    private function products()
    {
        return Product::live()->sorted()->with([
            'downloads' => fn ($q) => $q->live()->sorted(),
            'screenshots' => fn ($q) => $q->live()->sorted(),
        ]);
    }

    private function schoolList()
    {
        return School::live()->sorted()->with(['product' => fn ($q) => $q->live(), 'desktopProduct' => fn ($q) => $q->live()]);
    }

    private function testimonials()
    {
        return Testimonial::live()->whereHas('school', fn ($q) => $q->live())->with('school')->orderByDesc('is_featured')->sorted();
    }

    public function home()
    {
        ConsoleSchools::refreshLater();
        $features = Feature::live()->whereHas('group', fn ($q) => $q->live())->with('group')->get()
            ->sortBy(fn ($f) => [$f->group->sort, $f->sort, $f->id]);
        $audiences = collect(Feature::AUDIENCES)
            ->map(fn ($label, $key) => ['label' => $label, 'features' => $features->filter(fn ($f) => in_array($key, $f->audiences ?? [], true))->values()])
            ->filter(fn ($a) => $a['features']->isNotEmpty());

        return view('site.home', [
            'audiences' => $audiences,
            'featureCount' => $features->count(),
            'products' => $this->products()->get(),
            'newFeatures' => $features->where('is_new', true)->values(),
            'ribbon' => $features->unique('feature_group_id')->merge($features->where('is_new', true))->merge($features)->unique('id')->take(14)->values(),
            'schools' => $this->schoolList()->limit(12)->get(),
            'testimonials' => $this->testimonials()->limit(3)->get(),
            'faqs' => Faq::live()->sorted()->limit(6)->get(),
            'posts' => Post::live()->sorted()->limit(3)->get(),
        ]);
    }

    public function features()
    {
        $groups = FeatureGroup::live()->sorted()->with(['features' => fn ($q) => $q->live()->sorted()])->get()->filter(fn ($g) => $g->features->isNotEmpty());

        return view('site.features', compact('groups'));
    }

    public function apps()
    {
        return view('site.apps', ['products' => $this->products()->get()]);
    }

    public function app(Product $product)
    {
        abort_unless($product->is_published, 404);
        $product->load(['downloads' => fn ($q) => $q->live()->sorted(), 'screenshots' => fn ($q) => $q->live()->sorted()]);

        return view('site.app', [
            'product' => $product,
            'others' => $this->products()->whereKeyNot($product->id)->get(),
            'schools' => $this->schoolList()->where(fn ($q) => $q->where('product_id', $product->id)->orWhere('desktop_product_id', $product->id))->get(),
        ]);
    }

    public function download(Download $download)
    {
        abort_unless($download->is_published && $download->product->is_published && $download->product->status !== 'soon', 404);
        $disk = Storage::disk('installers');
        $hasFile = $download->file && $disk->exists($download->file);
        abort_unless($hasFile || $download->url, 404);
        Download::whereKey($download->id)->increment('hits');

        if ($hasFile) {
            $type = str_ends_with($download->file, '.apk') ? 'application/vnd.android.package-archive' : 'application/octet-stream';

            return $disk->download($download->file, $download->file_name ?: basename($download->file), ['Content-Type' => $type]);
        }

        return redirect()->away($download->url);
    }

    public function schools(Request $request)
    {
        ConsoleSchools::refreshLater();

        return view('site.schools', [
            'schools' => $this->schoolList()->get(),
            'testimonials' => $this->testimonials()->get(),
        ]);
    }

    public function school(School $school)
    {
        abort_unless(School::live()->whereKey($school->id)->exists(), 404);
        ConsoleSchools::refreshLater();

        return view('site.school', [
            'school' => $school->load(['product' => fn ($q) => $q->live(), 'desktopProduct' => fn ($q) => $q->live()]),
            'others' => $this->schoolList()->whereKeyNot($school->id)->limit(3)->get(),
            'testimonials' => $school->testimonials()->live()->orderByDesc('is_featured')->sorted()->get(),
        ]);
    }

    /** One page for each kind of user. */
    public function who(string $who)
    {
        $roles = Roles::all();
        abort_unless(isset($roles[$who]), 404);

        return view('site.who', [
            'who' => $who,
            'role' => $roles[$who],
            'others' => array_diff_key($roles, [$who => 1]),
            'features' => Feature::live()->whereJsonContains('audiences', $who)->whereHas('group', fn ($q) => $q->live())->with('group')->get()
                ->sortBy(fn ($f) => [$f->group->sort, $f->sort, $f->id])->values(),
            'guides' => Guide::live()->sorted()->whereJsonContains('audiences', $who)->limit(4)->get(),
        ]);
    }

    public function editions()
    {
        return view('site.editions', ['products' => Product::live()->get()->keyBy('slug')]);
    }

    public function help()
    {
        return view('site.help', ['guides' => Guide::live()->sorted()->get(), 'faqs' => Faq::live()->sorted()->get()]);
    }

    public function guide(Guide $guide)
    {
        abort_unless($guide->is_published, 404);

        return view('site.guide', ['guide' => $guide, 'others' => Guide::live()->sorted()->whereKeyNot($guide->id)->get()
            ->sortByDesc(fn ($g) => count(array_intersect($g->audiences ?? [], $guide->audiences ?? [])))->take(4)->values()]);
    }

    public function pricing()
    {
        $plans = Plan::live()->sorted()->get();
        abort_if($plans->isEmpty(), 404);

        return view('site.pricing', compact('plans'));
    }

    public function news()
    {
        return view('site.news', ['posts' => Post::live()->sorted()->paginate(9)]);
    }

    public function post(Post $post)
    {
        abort_unless(Post::live()->whereKey($post->id)->exists(), 404);

        return view('site.post', compact('post'));
    }

    public function page(Page $page)
    {
        abort_unless($page->is_published, 404);

        return view('site.page', ['page' => $page, 'team' => $page->slug === 'about' ? TeamMember::live()->sorted()->get() : null]);
    }

    public function contact()
    {
        return view('site.contact', ['faqs' => Faq::live()->sorted()->get()]);
    }

    public function sendLead(Request $request)
    {
        // People never see this box; robots fill it in.
        if ($request->filled('website')) {
            return redirect()->route('contact')->with('sent', true);
        }

        $data = $request->validate([
            'kind' => 'required|in:demo,message',
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:40', 'regex:/^[0-9+()\s-]{7,}$/'],
            'email' => 'nullable|email|max:255',
            'school' => 'nullable|required_if:kind,demo|string|max:255',
            'role' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'students' => 'nullable|string|max:40',
            'message' => 'nullable|required_if:kind,message|string|max:3000',
        ], [
            'phone.regex' => 'Enter a phone number we can call.',
            'school.required_if' => 'Tell us the name of the school.',
            'message.required_if' => 'Write your message.',
        ]);
        $lead = Lead::create($data);
        $this->notify('New enquiry from '.$lead->name, collect($data)->except('kind')->filter()->map(fn ($v, $k) => ucfirst($k).': '.$v)->implode("\n")."\n\n".route('admin.lead', $lead));

        return redirect()->route('contact')->with('sent', true);
    }

    public function share(string $token)
    {
        return view('site.share', ['school' => School::where('share_token', $token)->firstOrFail()]);
    }

    public function sendTestimonial(Request $request, string $token)
    {
        $school = School::where('share_token', $token)->firstOrFail();
        if ($request->filled('website')) {
            return back()->with('sent', true);
        }

        $data = $request->validate([
            'person' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'quote' => 'required|string|min:20|max:2000',
            'rating' => 'nullable|integer|between:1,5',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'consent' => 'accepted',
        ], [
            'quote.min' => 'Write a little more, at least a sentence.',
            'consent.accepted' => 'We need your permission before we can show this.',
        ], ['person' => 'name', 'quote' => 'experience']);

        $photo = $request->hasFile('photo')
            ? $request->file('photo')->storeAs('testimonials', Str::random(24).'.'.$request->file('photo')->extension(), 'uploads')
            : null;
        $t = $school->testimonials()->create([
            'person' => $data['person'], 'role' => $data['role'], 'quote' => $data['quote'], 'rating' => $data['rating'] ?? null,
            'photo' => $photo, 'from_school' => true, 'consented_at' => now(), 'is_published' => false,
        ]);
        $this->notify('New testimonial from '.$school->name, $t->person.', '.$t->role."\n\n".$t->quote."\n\nReview it: ".route('admin.edit', ['testimonials', $t->id]));

        return back()->with('sent', true);
    }

    public function sitemap()
    {
        $urls = collect([route('home'), route('features'), route('apps'), route('schools'), route('contact'),
            route('offline'), route('start'), route('safety'), route('editions'), route('help')])
            ->merge(array_map(fn ($w) => route('for', $w), array_keys(Roles::all())))
            ->merge(Guide::live()->get()->map(fn ($g) => route('guide', $g->slug)))
            ->merge(Product::live()->get()->map(fn ($p) => route('app', $p->slug)))
            ->merge(School::live()->get()->map(fn ($s) => route('school', $s->slug)))
            ->merge(Post::live()->get()->map(fn ($p) => route('post', $p->slug)))
            ->merge(Page::live()->get()->map(fn ($p) => route('page', $p->slug)));
        if (Plan::live()->exists()) {
            $urls->push(route('pricing'));
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            .$urls->map(fn ($u) => '<url><loc>'.e($u).'</loc></url>')->implode('').'</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /** The enquiry is already saved, so a mail problem must never stop the visitor. */
    private function notify(string $subject, string $body): void
    {
        $to = Setting::read('notify_email');
        if (! $to) {
            return;
        }
        try {
            Mail::raw($body, fn ($m) => $m->to($to)->subject($subject));
        } catch (\Throwable $e) {
            Log::error('Notification email failed: '.$e->getMessage());
        }
    }
}
