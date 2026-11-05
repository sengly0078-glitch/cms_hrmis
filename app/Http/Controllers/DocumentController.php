<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\SubPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function index()
    {
        $data = [
            'documents' => Document::with('subpage')->latest()->paginate(10),
            'subpages' => SubPage::where('status', 1)->get(),
        ];

        return view('admin.document.index')->with($data);
    }

    public function store(Request $request)
    {
        // dd($request->all(), $request->file('filepath'));
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_page_id' => 'required',
            'doc_date' => 'nullable|string',
            'filepath' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:40960', //  កែត្រង់នេះពី 'file' មកជា 'filepath'
        ]);

        $filePath = null;

        if ($request->hasFile('filepath')) {
            $file = $request->file('filepath');
            $filename = time() . '_' . $file->getClientOriginalName();

            // ផ្លាស់ទី File ទៅកាន់ public/documents
            $file->move(public_path('documents'), $filename);

            // កំណត់ Path សម្រាប់រក្សាទុកក្នុង Database
            $filePath = 'documents/' . $filename;
        }

        Document::create([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'doc_date' => $request->doc_date,
            'file_path' => $filePath,
            'sub_page_id' => $request->sub_page_id,
        ]);

        $notification = [
            'message' => 'Document uploaded successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('document.index')->with($notification);
    }

    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'sub_page_id' => 'required',
            'doc_date' => 'nullable|string',
            'filepath' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:40960', // nullable: មិនបាច់บังคับដាក់ថ្មីក៏បាន
        ]);

        $filePath = $document->file_path; // រក្សា path ចាស់ទុក ប្រសិនបើគ្មានការ Upload File ថ្មី

        if ($request->hasFile('filepath')) {
            // លុប file ចាស់ចោលបើមាន
            if ($document->file_path && file_exists(public_path($document->file_path))) {
                unlink(public_path($document->file_path));
            }

            $file = $request->file('filepath');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('documents'), $filename);
            $filePath = 'documents/' . $filename;
        }

        $document->update([
            'title' => $request->title,
            'doc_date' => $request->doc_date,
            'file_path' => $filePath,
            'sub_page_id' => $request->sub_page_id,
        ]);

        $notification = [
            'message' => 'Document updated successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('document.index')->with($notification);
    }

    public function delete($id)
    {
        $document = Document::findOrFail($id);

        // លុប File ពី Server ប្រសិនបើមាន
        if ($document->file_path && file_exists(public_path($document->file_path))) {
            unlink(public_path($document->file_path));
        }

        $document->delete();

        $notification = [
            'message' => 'Document deleted successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('document.index')->with($notification);
    }
}
