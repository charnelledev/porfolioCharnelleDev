<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        // Compte les éléments
        $projects = Project::count();
        $services = Service::count();
        $testimonials = Testimonial::count();
        $contacts = Contact::count();

        // Graphique (exemple : projets par mois)
        $projectsPerMonth = Project::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();
     $recentProjects = Project::latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'projects',
        'services',
        'testimonials',
        'contacts',
        'projectsPerMonth',
        'recentProjects'
    ));
}

}
