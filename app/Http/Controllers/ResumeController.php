<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ResumeController extends Controller
{
    public function index() {
        return view('builder');
    }

    public function generate(Request $request) {
    $data = $request->all();

    // Photo Upload Logic (Jo aapki pehle se thi)
    if($request->hasFile('photo')) {
        $path = $request->file('photo')->store('resumes', 'public');
        $data['photo'] = $path;
    } else {
        $data['photo'] = null;
    }

// If Skills/Languages are comma-separated strings in one field, convert to arrays (for @foreach loop in blade)
if(!empty($data['skills'])) { $data['skills_array'] = explode(',', $data['skills']); }
if(!empty($data['languages'])) { $data['languages_array'] = explode(',', $data['languages']); }

// Template selection (easy path)
$viewName = 'template' . ($request->template_id ?? 1); 

// Compact with 'data' key (taake view mein $data['...'] ya individual variables dono use ho sakein)
$pdf = Pdf::loadView($viewName, ['data' => $data]);
return $pdf->download('My_Resume.pdf');
}
}