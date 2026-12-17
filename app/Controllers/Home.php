<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $session = session();
        if ($session->get('isLoggedIn'))
        {
             //pr($session);die('loggedin');
            return redirect()->to('/Contractors');
        }else{
            // Karan
        return view('loginv2');
        }
    }
}
?>