<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Repositories\UserRepo;

class HomeController extends Controller
{
    protected $user;
    public function __construct(UserRepo $user)
    {
        $this->user = $user;
    }


    public function index()
    {
        return redirect()->route('dashboard');
    }
    public function login()
    {
         $d=[];
        if(Qs::userIsTeamSAT()){
            $d['users'] = $this->user->getAll();
        }
        return redirect()->route('Auth.login');
    }


    public function home_section()
    {
         return view('index');
    }
     public function privacy_policy()
    {
        return view('privacy');
    }

    public function terms_of_use()
    {
        return view('terms');
    }
        public function contact_us()
    {
        return view('contact');
    }

    public function about_us()
    {
        return view('about');
    }
    

    // public function privacy_policy()
    // {
    //     $data['app_name'] = config('app.name');
    //     $data['app_url'] = config('app.url');
    //     $data['contact_phone'] = Qs::getSetting('phone');
    //     return view('pages.other.privacy_policy', $data);
    // }

    // public function terms_of_use()
    // {
    //     $data['app_name'] = config('app.name');
    //     $data['app_url'] = config('app.url');
    //     $data['contact_phone'] = Qs::getSetting('phone');
    //     return view('pages.other.terms_of_use', $data);
    // }

    public function dashboard()
    {
        $d=[];
        if(Qs::userIsTeamSAT()){
            $d['users'] = $this->user->getAll();
        }

        return view('pages.support_team.dashboard', $d);
    }
}
