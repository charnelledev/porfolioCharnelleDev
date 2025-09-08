<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
   use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Contact;
use Carbon\Carbon;

class DashboardController extends Controller
{


public function index()
{
    $projects = Project::count();
    $services = Service::count();
    $testimonials = Testimonial::count();
    $contacts = Contact::count();

    // Graphiques
    $projectsPerMonth = Project::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

    $servicesPerMonth = Service::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

    $messagesPerMonth = Contact::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

    $testimonialsPerWeek = Testimonial::selectRaw('WEEK(created_at) as week, COUNT(*) as total')
        ->groupBy('week')
        ->pluck('total','week')
        ->toArray();

    $recentProjects = Project::latest()->take(5)->get();

    return view('admin.dashboard', [
    'projects' => $projects,
    'services' => $services,
    'contacts' => $contacts,
    'testimonials' => $testimonials,
    'recentProjects' => $recentProjects,
    'projectsPerMonth' => $projectsPerMonth,
    'servicesPerMonth' => $servicesPerMonth,
    'messagesPerMonth' => $messagesPerMonth,
    'testimonialsPerWeek' => $testimonialsPerWeek
]);

}


}
