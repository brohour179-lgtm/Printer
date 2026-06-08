<?php
/**
 * Home Controller
 */

class HomeController extends Controller {
    
    public function index() {
        $this->view('home', [
            'title' => 'Home',
            'isLoggedIn' => Security::isLoggedIn()
        ]);
    }
}
