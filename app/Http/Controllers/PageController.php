<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Throwable;

class PageController extends Controller
{
    private const PAGES = [
        '' => [
            'view' => 'pages.home',
            'title' => 'Rovigo in Love | Corri con il cuore',
            'description' => 'Rovigo in Love: Brooks Half Marathon, Relay in Love e City Run nel cuore di Rovigo. Sport, divertimento e passione da vivere insieme.',
            'canonical' => 'https://www.rovigoinlove.it/',
            'bodyClass' => 'home-page',
        ],
        'contattaci' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Rovigo in Love',
            'description' => 'Contatta lo staff di Rovigo in Love per informazioni su iscrizioni, percorsi e organizzazione.',
            'canonical' => 'https://www.rovigoinlove.it/contattaci',
        ],
        'contatti' => [
            'view' => 'pages.contattaci',
            'title' => 'Contatti | Rovigo in Love',
            'description' => 'Contatta lo staff di Rovigo in Love per informazioni su iscrizioni, percorsi e organizzazione.',
            'canonical' => 'https://www.rovigoinlove.it/contattaci',
        ],
        'cookie-policy' => [
            'view' => 'pages.cookie-policy',
            'title' => 'Cookie Policy | Rovigo in Love',
            'description' => 'Informativa sull\'uso dei cookie del sito Rovigo in Love.',
            'canonical' => 'https://www.rovigoinlove.it/cookie-policy',
        ],
        'partnership' => [
            'view' => 'pages.partnership',
            'title' => 'Charity e partner | Rovigo in Love',
            'description' => 'Sponsor, istituzioni e progetti solidali di Rovigo in Love.',
            'canonical' => 'https://www.rovigoinlove.it/partnership',
        ],
        'privacy-policy' => [
            'view' => 'pages.privacy-policy',
            'title' => 'Privacy Policy | Rovigo in Love',
            'description' => 'Informativa privacy per iscrizioni e contatti di Rovigo in Love.',
            'canonical' => 'https://www.rovigoinlove.it/privacy-policy',
        ],
        'regolamento' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamenti e informazioni | Rovigo in Love',
            'description' => 'Regolamenti di Rovigo in Love: partecipazione, distanze, certificazioni e informazioni utili.',
            'canonical' => 'https://www.rovigoinlove.it/regolamento',
        ],
        'termini-condizioni' => [
            'view' => 'pages.regolamento',
            'title' => 'Regolamenti e informazioni | Rovigo in Love',
            'description' => 'Regolamenti di Rovigo in Love: partecipazione, distanze, certificazioni e informazioni utili.',
            'canonical' => 'https://www.rovigoinlove.it/regolamento',
        ],
    ];

    private const HOME_ALIASES = [
        'come-arrivare',
        'gallery',
        'orario',
        'percorsi',
        'ricettivita',
        'styleguide',
    ];

    public function show(?string $slug = ''): Response
    {
        $slug = trim((string) $slug, '/');
        $slug = Str::replaceEnd('.php', '', $slug);

        if (in_array($slug, self::HOME_ALIASES, true)) {
            $slug = '';
        }

        abort_unless(array_key_exists($slug, self::PAGES), 404);

        $page = self::PAGES[$slug];
        $data = [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $page['canonical'],
            'bodyClass' => $page['bodyClass'] ?? '',
        ];

        if ($page['view'] === 'pages.home') {
            try {
                $data['totalIscritti'] = Ticket::whereNotNull('unique_ticket_code')->count();
            } catch (Throwable $e) {
                $data['totalIscritti'] = 0;
            }
        }

        return response()->view($page['view'], $data);
    }
}
