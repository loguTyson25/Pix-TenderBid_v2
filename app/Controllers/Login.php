<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->get('isLoggedIn'))
        {
             //pr($session);die('loggedin');
            return redirect()->to('/Contractors');
        }else{
        return view('loginv2');
        }
    }
}
