<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Headers;
use App\Models\Services;
use App\Models\Trayectory;
use App\Models\TeamMember;
use App\Models\Setting;
use App\Models\Client;

class PortafolioController extends Controller
{
    //
public function index()
{
    $settings = Setting::latest('id')->first() ?? (object)[
        'site_name' => 'Mi Sitio',
        'logo' => 'navbar-logo.svg',
        'favicon' => 'favicon.ico',
        'copyright' => 'Mi Sitio 2025',
        'background_page' => 'bgSecction.png',
        'primary_color' => '#3490dc',
        'secondary_color' => '#ffed4a',
        'phone' => '593XXXXXXXXX',
        'email' => 'notiene@notiene.com',
        'telegram'=>'notiene',
        
    ]
    ; // Obtener la configuración del sitio

    $proyectos = Proyecto::paginate();
    $header = Headers::latest('id')->first() ?? (object)[
    'image' => 'header-bg.jpg',
    'titulo' => 'Bienvenido a mi sitio',
    'subtitulo' => 'Subtítulo por defecto',
    'button_text' => 'Saber más',
    ];
    $services = Services::paginate();
    $trayectories = Trayectory::orderBy('order', 'asc')->get();
    $teamMembers = TeamMember::paginate();
    $clients = Client::where('enabled', true)->orderBy('id')->get();
    
    return view('welcome', compact('settings','proyectos', 'header','services', 'trayectories', 'teamMembers', 'clients'));
}

}
