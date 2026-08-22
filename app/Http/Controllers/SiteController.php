<?php

namespace App\Http\Controllers;

use App\Support\SvData;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'pageTitle' => null,
            'templates' => SvData::templates(),
            'testimonials' => SvData::testimonials(),
            'plans' => SvData::plans(),
        ]);
    }

    public function templates(): View
    {
        return view('pages.templates', [
            'pageTitle' => 'Modelos prontos',
            'templates' => SvData::templates(),
        ]);
    }

    public function fill(string $slug): View
    {
        $survey = SvData::surveyBySlug($slug);

        return view('pages.fill', [
            'pageTitle' => $survey ? $survey['title'] : 'Formulário',
            'slug' => $slug,
            'survey' => $survey,
        ]);
    }

    public function thanks(string $slug): View
    {
        $survey = SvData::surveyBySlug($slug);

        return view('pages.thanks', [
            'pageTitle' => 'Obrigado por responder',
            'slug' => $slug,
            'survey' => $survey,
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Fale com a gente']);
    }
}
