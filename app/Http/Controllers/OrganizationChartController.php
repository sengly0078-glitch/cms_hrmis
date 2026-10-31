<?php

namespace App\Http\Controllers;

use App\Models\OrganizationChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationChartController extends Controller
{
    public function index()
    {
        $data = [
            'orgCharts' => OrganizationChart::with('parent')->orderBy('order')->paginate(10),
            'parents' => OrganizationChart::all(), // សម្រាប់ជ្រើសរើសមន្ត្រីថ្នាក់លើ (Parent Supervisor)
        ];
        return view('admin.organization-chart.index')->with($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_kh' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parent_id' => 'nullable|exists:organization_charts,id',
            'order' => 'nullable|integer',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('upload/org'), $filename);
            $photoPath = 'upload/org/' . $filename;
        }

        OrganizationChart::create([
            'user_id' => Auth::id(),
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'position' => $request->position,
            'photo' => $photoPath,
            'parent_id' => $request->parent_id,
            'order' => $request->order ?? 0,
        ]);

        $notification = [
            'message' => 'Organization member added successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('organization-chart.index')->with($notification);
    }

    public function update(Request $request, $id)
    {
        $orgChart = OrganizationChart::findOrFail($id);

        $request->validate([
            'name_kh' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'position' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'parent_id' => 'nullable|exists:organization_charts,id',
            'order' => 'nullable|integer',
        ]);

        $photoPath = $orgChart->photo; // រក្សា path រូបភាពចាស់ទុក

        if ($request->hasFile('photo')) {
            // លុបរូបភាពចាស់ចេញពី Server ប្រសិនបើមាន
            if ($orgChart->photo && file_exists(public_path($orgChart->photo))) {
                unlink(public_path($orgChart->photo));
            }

            // កន្លែងនេះដែលត្រូវកែបន្ថែម (កំណត់អថេរ $file ឱ្យបានត្រឹមត្រូវ)
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('upload/org'), $filename);
            $photoPath = 'upload/org/' . $filename;
        }

        $orgChart->update([
            'name_kh' => $request->name_kh,
            'name_en' => $request->name_en,
            'position' => $request->position,
            'photo' => $photoPath,
            'parent_id' => $request->parent_id,
            'order' => $request->order ?? 0,
        ]);

        $notification = [
            'message' => 'Organization member updated successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('organization-chart.index')->with($notification);
    }

    public function delete($id)
    {
        $orgChart = OrganizationChart::findOrFail($id);

        // លុបរូបភាពចាស់ចេញពី Server ប្រសិនបើមាន
        if ($orgChart->photo && file_exists(public_path($orgChart->photo))) {
            unlink(public_path($orgChart->photo));
        }

        $orgChart->delete();

        $notification = [
            'message' => 'Organization member deleted successfully.',
            'alert-type' => 'success'
        ];

        return redirect()->route('organization-chart.index')->with($notification);
    }
}
