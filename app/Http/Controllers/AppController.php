<?php

namespace App\Http\Controllers;

use App\Support\SvData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function forms(): View
    {
        return view('pages.app.forms', ['pageTitle' => 'Formulários']);
    }

    public function builder(string $id): View
    {
        $survey = SvData::surveyById((int) $id);

        return view('pages.app.builder', [
            'pageTitle' => $survey ? $survey['title'] : 'Construtor',
            'surveyId' => (int) $id,
        ]);
    }

    public function results(string $id): View
    {
        $survey = SvData::surveyById((int) $id);

        return view('pages.app.results', [
            'pageTitle' => $survey ? $survey['title'].' — Respostas' : 'Respostas',
            'surveyId' => (int) $id,
        ]);
    }

    public function templates(): View
    {
        return view('pages.app.templates', ['pageTitle' => 'Biblioteca de modelos']);
    }

    public function contacts(): View
    {
        return view('pages.app.contacts', ['pageTitle' => 'Contatos']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
