<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Page d'accueil
    public function home()
    {
        $projects = [
            [
                'title' => 'Boutique en ligne',
                'desc'  => 'Site e-commerce complet avec paiement, tableau d\'administration et optimisation SEO.',
                'stack' => 'Laravel • Tailwind',
                'image' => '/assets/projects/project-1.png',
                'demo'  => '#',
                'github'=> '#',
            ],
            [
                'title' => 'Portfolio d\'agence',
                'desc'  => 'Design sur-mesure et intégration responsive pour une agence créative.',
                'stack' => 'Laravel • Alpine',
                'image' => '/assets/projects/project-2.png',
                'demo'  => '#',
                'github'=> '#',
            ],
            [
                'title' => 'Application SaaS',
                'desc'  => 'Dashboard, authentification et API pour un service SaaS.',
                'stack' => 'Laravel • Vue',
                'image' => '/assets/projects/project-3.png',
                'demo'  => '#',
                'github'=> '#',
            ],
        ];

        $testimonials = [
            [
                'text'   => 'Charnelle a transformé notre idée en site web performant et esthétique !',
                'author' => 'Marie Dupont',
                'role'   => 'CEO, Startup',
            ],
            [
                'text'   => 'Travail rapide, communication excellente et résultat impeccable.',
                'author' => 'Jean Martin',
                'role'   => 'Freelancer',
            ],
            [
                'text'   => 'Je recommande vivement pour tout projet web ou UI/UX design.',
                'author' => 'Lucie Bernard',
                'role'   => 'Marketing Manager',
            ],
        ];

        return view('pages.home', compact('projects', 'testimonials'));
    }

    // Autres pages statiques
    public function about() { return view('pages.about'); }
    public function services() { return view('pages.services'); }
    public function projects() 
    { 
        $projects = $this->home()->getData()['projects'] ?? []; // récupère les projets pour la page complète
        return view('pages.projects', compact('projects')); 
    }
    public function testimonials()
    {
        $testimonials = $this->home()->getData()['testimonials'] ?? [];
        return view('pages.testimonials', compact('testimonials'));
    }
    public function contact() { return view('pages.contact'); }
}
