<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Gallerries;
use App\Models\MainPage;
use App\Models\Post;
use App\Models\Slider;
use App\Models\SubPage;
use Illuminate\Http\Request;

class WebFrondendController extends Controller
{
    public function index()
    {
        $data = [
            'mainpages' => MainPage::where('status', 1)->get(),
            'subpages' => SubPage::all(),
            'slides' => Slider::where('status', 1)->orderBy('order', 'asc')->get(), // អាចតម្រៀបតាម order និង status = 1
            'posts' => Post::where('status', 1)->latest()->take(3)->get(),
            'galleries' => Gallerries::orderBy('order', 'asc')->get(),
        ];

        return view('frontend.index', $data);
    }

    public function mainpage($id)
    {
        $main = MainPage::findOrFail($id);

        // ទាញយក Subpages ទាំងអស់ដែលស្ថិតក្រោម MainPage នេះ
        $subpages = SubPage::where('main_page_id', $main->id)->get();

        $data = [
            'menu' => MainPage::where('status', 1)->get(),
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $main,
            'subpages' => $subpages,
            'posts' => Post::where('main_page_id', $id)->latest()->paginate(10),
        ];

        return view('frontend.mainpage.office', $data);
    }

    public function subpage($id)
    {
        $sub = SubPage::findOrFail($id);

        // ទាញយក Subpages ទាំងអស់ដែលមាន main_page_id ដូចគ្នា ដើម្បីឱ្យ Sidebar នៅតែបង្ហាញដដែល
        $subpages = SubPage::where('main_page_id', $sub->main_page_id)->get();

        $data = [
            'menu' => MainPage::where('status', 1)->get(),
            'mainpages' => MainPage::where('status', 1)->get(),
            'main' => $sub,
            'subpages' => $subpages,
            'posts' => Post::where('main_page_id', $id)->latest()->paginate(10),
        ];

        return view('frontend.subpage', $data);
    }

    public function legalDocument()
    {
        $documents = Document::all();

        $main = MainPage::with('subpage')->where('slug', 'legal-norms')->first();
        // dd($main);
        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'main' => $main,
            // 'subpages' => SubPage::where('status', 1)->get(),
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => $documents,
        ];

        return view('frontend.mainpage.legalDocument', $data); // ឬឈ្មោះ view របស់អ្នក
    }

    public function administrativeReform()
    {
        $main = MainPage::with('subpage')->where('slug', 'administrative-reform')->first();

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'main' => $main,
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => Document::all(),
        ];
        return view('frontend.mainpage.administrative-reform')->with($data);
    }

    public function publication()
    {
        $main = MainPage::with('subpage')->where('slug', 'publications')->first();

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'main' => $main,
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => Document::all(),
        ];
        return view('frontend.mainpage.publication')->with($data);
    }
    public function infoDocument()
    {
        $main = MainPage::with('subpage')->where('slug', 'information-and-documents')->first();

        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'main' => $main,
            'subpages' => $main ? $main->subpage : collect(),
            'documents' => Document::all(),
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

    public function details($id)
    {
        $data = [
            'mainpages' => MainPage::where('status', 1)->get(), // ត្រូវមាន ដើម្បីឱ្យ Navbar ដំណើរការ
            'subpages' => SubPage::where('status', 1)->get(),
            'posts' => Post::findOrFail($id),
            'recentPosts' => Post::where('id', '!=', $id)->where('status', 1)->latest()->take(5)->get(),
        ];
        return view('frontend.detail')->with($data);
    }
}
