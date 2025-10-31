<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Administrador extends CI_Controller {

    public function index() {
        $this->load->view('admin/index.php');
    }

      public function profile() {
        $this->load->view('admin/settings.php');
    }
    
     public function signin() {
        $this->load->view('admin/signin.php');
    }

     public function signup() {
        $this->load->view('admin/signup.php');
    }
    
}
