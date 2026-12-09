<?php

namespace App\Http\Controllers;

use App\Models\AlurStep;
use App\Models\ContactSetting;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PartnerCampus;
use App\Models\Post;
use App\Models\Program;
use App\Support\HomepageBlog;
use App\Support\HomepageSections;
use App\Support\SeoHead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): Response
    {
        $html = file_get_contents(resource_path('assets/reference/index.html'));
        $posts = Post::query()->published()->orderByDesc('published_at')->orderBy('id')->get();
        $programs = Program::query()->published()->orderBy('sort')->orderBy('id')->get();
        $steps = AlurStep::query()->published()->orderBy('sort')->orderBy('id')->get();
        $galleries = Gallery::query()->published()->with('photos')->orderBy('sort')->orderBy('id')->get();
        $slides = HeroSlide::query()->published()->orderBy('sort')->orderBy('id')->get();
        $campuses = PartnerCampus::query()->published()->orderBy('sort')->orderBy('id')->get();
        $contact = ContactSetting::query()->with('links')->first();

        $html = HomepageBlog::apply($html, $posts);
        $html = HomepageSections::programs($html, $programs);
        $html = HomepageSections::alur($html, $steps);
        $html = HomepageSections::galleries($html, $galleries);
        $html = HomepageSections::slides($html, $slides);
        $html = HomepageSections::partners($html, $campuses);
        $html = HomepageSections::contact($html, $contact, $contact?->links ?? collect());
        $html = SeoHead::apply($html);

        return response($html);
    }

    public function show(Page $page): Response|View
    {
        abort_unless($page->is_published, 404);

        if ($page->slug === 'beranda') {
            return $this->home();
        }

        $page->load('sections');
        $contact = ContactSetting::query()->with('links')->first();

        return view('site.show', [
            'page' => $page,
            'menus' => $this->menus(),
            'contact' => $contact,
        ]);
    }

    /**
     * @return Collection<int, Menu>
     */
    private function menus()
    {
        return Menu::query()
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->with([
                'page',
                'children' => fn ($query) => $query->where('is_visible', true)->with('page')->orderBy('sort')->orderBy('id'),
            ])
            ->orderBy('sort')
            ->orderBy('id')
            ->get();
    }
}
