<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $data = [
            'contacts' => Contact::latest()->paginate(10),
        ];
        return view('admin.contact.index')->with($data);
    }


    public function show($id)
    {
        $data = [
            // 'data' => Contact::all(),
            'contact' => Contact::findOrFail($id),
        ];

        // if want read on message change from unread to read
        if ($data['contact']->status == 'unread') {
            $data['contact']->update(['status' => 'Read']);
        }

        return view('admin.contact.show')->with($data);
    }

    public function delete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        $notification = [
            'message' => 'Contact deleted successfully.',
            'alert-type' => 'success',
        ];
        return redirect()->route('contact.index')->with($notification);
    }
}
