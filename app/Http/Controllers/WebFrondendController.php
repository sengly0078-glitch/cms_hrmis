<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Document;
use App\Models\Gallerries;
use App\Models\MainPage;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\SubPage;
use Illuminate\Http\Request;

class WebFrondendController extends Controller
{
    public function index()
    {
        $data = [
            'mainpages' => MainPage::where('status', 1)->orderBy('level', 'asc')->get(),
            'subpages' => SubPage::where('status', 1)->orderBy('level', 'asc')->get(),
            'slides' => Slider::where('status', 1)->orderBy('order', 'asc')->get(),
            'posts' => Post::where('status', 1)->latest()->take(3)->get(),
            'galleries' => Gallerries::orderBy('order', 'asc')->get(),

        ];

        return view('frontend.index', $data);
    }

    public function mainpage($id)
    {
        $main = MainPage::findOrFail($id);
        $main = MainPage::with('subpage')->where('slug', 'office')->first();

        // ទាញយក ID របស់ Subpages ទាំងអស់ដែលស្ថិតក្រោម MainPage នេះ
        $subpageIds = SubPage::where('main_page_id', $main->id)->pluck('id');

        // ទាញយក Posts ទាំងអស់ដែលចំណុះឱ្យ MainPage នេះ ឬ Subpages ក្រោមវា
        $posts = Post::where('main_page_id', $id)
            ->orWhereIn('sub_page_id', $subpageIds)
            ->latest()
            ->paginate(9);

        $data = [
            'menu' => MainPage::where('status', 1)->get(),
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            // រាប់ចំនួន posts ក្នុង subpage នីមួយៗស្រាប់
            'subpages' => SubPage::where('main_page_id', $main->id)->withCount('posts')->get(),
            'posts' => $posts,
        ];

        return view('frontend.office.mainpage', $data);
    }

    public function subpage($id)
    {
        $sub = SubPage::findOrFail($id);
        $subpages = SubPage::where('main_page_id', $sub->main_page_id)->withCount('posts')->get();

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'sub' => $sub,
            'subpages' => $subpages,
            'posts' => Post::where('sub_page_id', $id)->latest()->paginate(9),
        ];

        return view('frontend.office.subpage', $data);
    }
    public function legalDocument($id = null)
    {
        $main = MainPage::with('subpage')->where('id', 'legal-norms')->first();

        if (!$main) {
            $main = MainPage::with('subpage')->where('slug', 'legal-norms')->first();
        }

        // ប្រើ query ធម្មតាជាមួយ get() ដើម្បីឆែកមើលថាតើវាចេញទិន្នន័យអត់
        $documents = Document::when($id, function ($query, $subId) {
            return $query->where('sub_page_id', $subId);
        })->latest()->paginate(10)->appends(['id' => $id]);

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            'subpages' => $main ? SubPage::where('main_page_id', $main->id)->withCount('documents')->get() : collect(),
            'documents' => $documents,
            'selectedSubId' => $id,
            'sub' => $id ? SubPage::find($id) : null,
        ];

        return view('frontend.mainpage.legalDocument', $data);
    }

    public function administrativeReform($id = null)
    {
        // ១. ទាញយក MainPage របស់ "កំណែទម្រង់រដ្ឋបាល" ឱ្យបានត្រឹមត្រូវ
        $main = MainPage::with('subpage')->where('slug', 'administrative-reform')->first();

        // យក ID របស់ Subpages ទាំងអស់ដែលស្ថិតក្រោម MainPage នេះ
        $subpageIds = $main ? $main->subpage->pluck('id') : collect();

        // ២. ទាញយក Document តាម $id ដែលបានចុច ឬយកតែ Document ណាដែលមាន sub_page_id ស្ថិតក្នុង MainPage នេះ
        $documents = Document::when($id, function ($query, $subId) {
            return $query->where('sub_page_id', $subId);
        }, function ($query) use ($subpageIds) {
            return $query->whereIn('sub_page_id', $subpageIds);
        })->latest()->paginate(10)->appends(['id' => $id]);

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            'subpages' => $main ? SubPage::where('main_page_id', $main->id)->withCount('documents')->get() : collect(),
            'documents' => $documents,
            'selectedSubId' => $id,
            'sub' => $id ? SubPage::find($id) : null,
        ];

        return view('frontend.mainpage.administrative-reform', $data);
    }

    public function publication($id = null)
    {
        $main = MainPage::with('subpage')->where('slug', 'publications')->first();

        if (!$main) {
            $main = MainPage::with('subpage')->where('id', 'publications')->first();
        }

        $subpageIds = $main ? $main->subpage->pluck('id') : collect();

        // Filter យក Document តាម $id ប្រសិនបើមានចុចជ្រើសរើស Tab ណាមួយ
        $documents = Document::when($id, function ($query, $subId) {
            return $query->where('sub_page_id', $subId);
        }, function ($query) use ($subpageIds) {
            return $query->whereIn('sub_page_id', $subpageIds);
        })->latest()->paginate(10)->appends(['id' => $id]);

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => $documents,
            'selectedSubId' => $id,
        ];

        return view('frontend.mainpage.publication')->with($data);
    }

    public function infoDocument($id = null)
    {
        // ទាញយក MainPage តាម slug របស់ "ព័ត៌មាន និងឯកសារ"
        $main = MainPage::with('subpage')->where('slug', 'information-and-documents')->first();

        if (!$main) {
            $main = MainPage::with('subpage')->where('id', 'information-and-documents')->first();
        }

        $subpageIds = $main ? $main->subpage->pluck('id') : collect();

        // Filter យក Document តាម $id ប្រសិនបើมีการចុច Tab ណាមួយ
        $documents = Document::when($id, function ($query, $subId) {
            return $query->where('sub_page_id', $subId);
        }, function ($query) use ($subpageIds) {
            return $query->whereIn('sub_page_id', $subpageIds);
        })->latest()->paginate(10)->appends(['id' => $id]);

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => $documents,
            'selectedSubId' => $id,
            'sub' => $id ? SubPage::find($id) : null,
        ];

        return view('frontend.mainpage.infoDocument')->with($data);
    }

    public function connect()
    {

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'subpages' => SubPage::where('status', 1)->get(),
            'documents' => Document::all(),
        ];
        return view('frontend.mainpage.connect')->with($data);
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // អ្នកអាចរក្សាទុកចូល Database ត្រង់នេះ (ឧ. Contact::create($request->all());)
        Contact::create([
            'user_id' => auth()->check() ? auth()->id() : null,
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'unread', // កំណត់ status ដំបូងជា Unread
        ]);

        $notification = [
            'message' => 'Message Sent Successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->route('frontend.connect')->with($notification);
    }

    public function details($id)
    {
        $posts = Post::with('subPage')->where('status', 1)->findOrFail($id);
        $posts->increment('views');
        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'subpages' => SubPage::where('status', 1)->get(),
            'posts' => $posts,
            // ព័ត៌មានពេញនិយម (Popular Posts) - រៀបតាម View ច្រើនជាងគេ ធ្លាក់ចុះក្រោម
            'posts_popular' => Post::where('status', 1)
                ->where('id', '!=', $id) // បើចង់មិនឱ្យរាប់បញ្ចូល Post ដែលកំពុងអាន
                ->orderBy('views', 'desc')
                ->take(5)
                ->get(),
            'recentPosts' => Post::where('id', '!=', $id)->where('status', 1)->latest()->take(5)->get(),
        ];
        return view('frontend.detail')->with($data);
    }
}
