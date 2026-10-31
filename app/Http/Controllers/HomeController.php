<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\SubPage;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $recentDocuments = Document::with('user')->latest()->take(5)->get();
        $totalDocs = Document::count();
        $activeSubPages = SubPage::where('status', 1)->count();

        // រាប់ទិន្នន័យសម្រាប់ប្រអប់ស្ថិតិខាងលើ
        // $totalSubPages = SubPage::count(); // រាប់ចំនួន Sub-Pages ពិតប្រាកដ
        $totalUsers = User::count(); // រាប់ចំនួន User សរុបក្នុងប្រព័ន្ធ

        // គណនាចំនួនឯកសារខែនេះ និងខែមុន
        $currentMonthDocs = Document::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $lastMonthDocs = Document::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        // រូបមន្តគណនាភាគរយ (Percentage Change)
        if ($lastMonthDocs > 0) {
            $percentChange = round((($currentMonthDocs - $lastMonthDocs) / $lastMonthDocs) * 100, 1);
        } else {
            $percentChange = $currentMonthDocs > 0 ? 100 : 0;
        }

        // កំណត់សញ្ញា + ឬ - ខាងមុខភាគរយ
        $percentFormatted = ($percentChange >= 0 ? '+' : '') . $percentChange . '%';

        // រាប់ចំនួនតាមប្រភេទហ្វាលនីមួយៗសម្រាប់ Chart
        $pdfCount = Document::where('file_path', 'LIKE', '%.pdf')->count();
        $wordCount = Document::where('file_path', 'LIKE', '%.doc%')->count();
        $excelCount = Document::where('file_path', 'LIKE', '%.xls%')->count();
        $imageCount = Document::where('file_path', 'LIKE', '%.jpg%')
            ->orWhere('file_path', 'LIKE', '%.jpeg%')
            ->orWhere('file_path', 'LIKE', '%.png%')->count();

        return view('admin.home', compact(
            'recentDocuments',
            'totalDocs',
            'totalUsers',
            'currentMonthDocs',
            'lastMonthDocs',
            'percentFormatted',
            'activeSubPages',
            'pdfCount',
            'wordCount',
            'excelCount',
            'imageCount'
        ));
    }

    // public function userHome()
    // {
    //     return view('user.index');
    // }
}
