<?php
class Pages extends Controller {
    public function __construct(){

    }

    public function index(){
        $data = [
            'title' => 'Welcome to SafeKeeping',
            'description' => 'A simple and secure way to keep your money.'
        ];

        $this->view('pages/index', $data);
    }

    public function about(){
        $data = ['title' => 'About Us'];
        $this->view('pages/about', $data);
    }
}
