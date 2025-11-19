<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Internship;
use App\Models\Application;
use DB;

class HomeController extends Controller
{

 public function adminDashboard()
{
    if (Auth::user()->status != 0) {
        abort(403);
    }

    $applications = Application::count();
    $internship = Internship::count();
    $students = User::where('status', 1)->count();

    // Category Wise Chart (JOIN)
    $categoryData = Application::join('internship', 'internship.id', '=', 'application.internship_id')
        ->select('internship.category', DB::raw('COUNT(application.id) as total'))
        ->groupBy('internship.category')
        ->get();

    // Monthly Chart
    $monthlyData = Application::select(
            DB::raw("MONTHNAME(created_at) as month"),
            DB::raw("COUNT(*) as total")
        )
        ->groupBy('month')
        ->orderBy(DB::raw("MIN(created_at)"))
        ->get();

    return view('admindashboard', compact(
        'students','internship','applications',
        'categoryData','monthlyData'
    ));
}

    public function internships()
    {
        if (Auth::user()->status != 0) {
        abort(403); // forbidden
    }

    $allinternships = Internship::latest()->get();
        return view('internships',compact('allinternships'));
    }
    public function application()
    {
        if (Auth::user()->status != 0) {
        abort(403); // forbidden
    }

$applications = Application::with(['user', 'internship'])->get();
        return view('application',compact('applications'));
    }


public function editApplication($id)
{
    $app = Application::with(['user', 'internship'])->findOrFail($id);

    return view('admin-application-edit', compact('app'));
}


public function updateApplication(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'status' => 'required',
    ]);

    $app = Application::findOrFail($id);

    $app->update([
        'name' => $request->name,
        'email' => $request->email,
        'status' => $request->status,
    ]);

    return redirect()->route('adminDashboard')->with('success', 'Application Updated Successfully');
}


public function deleteApplication($id)
{
    $app = Application::findOrFail($id);
    $app->delete();

    return redirect()->back()->with('success', 'Application Deleted Successfully');
}



    public function adminAddInternship()
    {
        if (Auth::user()->status != 0) {
        abort(403); // forbidden
    }
        return view('admin-add-internship');
    }

    public function manageStudents()
    {
        if (Auth::user()->status != 0) {
        abort(403); // forbidden
    }
        $allstudent = User::latest()->get();
        return view('manage-students',compact('allstudent'));
    }

    public function destroy($id)
{
    $student = User::findOrFail($id);
    $student->delete();

    return redirect()->back()->with('success', 'Student removed successfully');
}


    public function adminProfile()
    {
        if (Auth::user()->status != 0) {
        abort(403); // forbidden
    }
        return view('admin-profile');
    }

    public function editStudent($id)
{
    $student = User::findOrFail($id);

    return view('manage-students-edit', compact('student'));
}

public function updateStudent(Request $request, $id)
{
    $student = User::findOrFail($id);

    // Validate inputs
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'course' => 'nullable|string',
    ]);

    // Update fields
    $student->name = $request->name;
    $student->email = $request->email;
    $student->course = $request->course;

    $student->save();

    return redirect()->back()->with('success', 'Student updated successfully!');
}



public function adminupdateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        "name" => "required",
        "email" => "required|email",
        "phone" => "nullable",
        "address" => "nullable",
        'profile' => 'nullable|mimes:png,jpg,jpeg,pdf|max:2048',

    ]);

    // Save image
    if ($request->hasFile('profile')) {
        $file = $request->file('profile');
        $filename = time() . '_profile.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $user->profile = $filename;
    }




    // Save text fields
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;

    $user->save();

    return back()->with('success', 'Admin Profile Updated Successfully!');
}



public function adminAddInternshipPost(Request $request)
{
    // Validate input
    $request->validate([
        'company_name'     => 'required|string|max:255',
        'position_title'   => 'required|string|max:255',
        'location'         => 'required|string|max:255',
        'duration'         => 'required|string|max:255',
        'stipend'          => 'nullable|string|max:255',
        'description'      => 'required|string',
        'requirements'     => 'required|string',
        'category'         => 'required|string|max:255',
        'apply_by'         => 'required|date',
    ]);

    // Create new internship
    $internship = new Internship();

    $internship->company_name   = $request->company_name;
    $internship->position_title = $request->position_title;
    $internship->location       = $request->location;
    $internship->duration       = $request->duration;
    $internship->stipend        = $request->stipend;
    $internship->description    = $request->description;
    $internship->requirements   = $request->requirements;
    $internship->category       = $request->category;
    $internship->apply_by       = $request->apply_by;

    $internship->save();

    return back()->with('success', 'Internship added successfully!');
}











    // Student Dashboard
    public function studentDashboard()
    {
        if (Auth::user()->status != 1) {
        abort(403); // forbidden
    }
    $applications = Application::with(['user', 'internship'])->get();

$allinternships = Internship::latest()->get();
        return view('studentdashboard',compact('allinternships','applications'));
    }
    public function studentInternship()
    {
        if (Auth::user()->status != 1) {
        abort(403); // forbidden
    }
    $allinternships = Internship::latest()->get();
        return view('student-internship',compact('allinternships'));
    }
    public function studentProfile()
    {
        if (Auth::user()->status != 1) {
        abort(403); // forbidden
    }
        return view('student-profile');
    }

public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        "name" => "required",
        "email" => "required|email",
        "phone" => "nullable",
        "address" => "nullable",
        "profile" => "nullable|image|mimes:png,jpg,jpeg",
        "cv" => "nullable|mimes:pdf",
        "coverletter" => "nullable|mimes:pdf",
    ]);

    // Save image
    if ($request->hasFile('profile')) {
        $file = $request->file('profile');
        $filename = time() . '_profile.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $user->profile = $filename;
    }

    // Save CV
    if ($request->hasFile('cv')) {
        $file = $request->file('cv');
        $filename = time() . '_cv.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $user->cv = $filename;
    }

    // Save Cover Letter
    if ($request->hasFile('coverletter')) {
        $file = $request->file('coverletter');
        $filename = time() . '_coverletter.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $user->coverletter = $filename;
    }

    // Save text fields
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;

    $user->save();

    return back()->with('success', 'Profile Updated Successfully!');
}


public function studentApply($id)
{
    if (Auth::user()->status != 1) {
        abort(403); // forbidden
    }

    // Internship find karna chaho to:
    $internship = Internship::findOrFail($id);

    return view('student-apply', compact('internship'));
}

public function studentForm(Request $request)
{
    $request->validate([
        'internship_id' => 'required',
        'user_id' => 'required',
        'name' => 'required|string',
        'email' => 'required|email',
        'cv' => 'required|mimes:pdf,doc,docx|max:2048',
    ]);

    // File Upload
    $fileName = time() . '_' . $request->cv->getClientOriginalName();
    $request->cv->move(public_path('uploads/resumes'), $fileName);

    // Save to DB
    Application::create([
        'internship_id' => $request->internship_id,
        'user_id' => $request->user_id,
        'name' => $request->name,
        'email' => $request->email,
        'cv' => $fileName,
        'status' => 0,
    ]);

    return back()->with('success', 'Application submitted successfully!');
}




}
