<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();

        $this->load->model('Auth_model');
        $this->load->library(array('form_validation','session'));
        $this->load->helper(array('url','form'));
    }

    // ================= SIGNUP PAGE =================
    public function signup(){
        $this->load->view('signup');
    }


    // ================= SAVE SIGNUP =================
    public function signupSave(){

        $this->form_validation->set_rules('name','Name','required');
        $this->form_validation->set_rules('lastname','LatName','required');
        $this->form_validation->set_rules('fathername','FatherName','required');
        $this->form_validation->set_rules('mothername','MotherName','required');
        $this->form_validation->set_rules('dob','DOB','required');
        $this->form_validation->set_rules('email','Email','required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password','Password','required|min_length[6]');

        if($this->form_validation->run() == FALSE){

            $this->load->view('signup');

        }else{

            // Upload Config
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size'] = 2048;

            $this->load->library('upload',$config);

            if($this->upload->do_upload('profile_image')){

                $image = $this->upload->data('file_name');

            }else{

                $image = '';

            }

            $data = array(

                'name' => $this->input->post('name'),
                'lastname' => $this->input->post('lastname'),
                'fathername' => $this->input->post('fathername'),
                'mothername' => $this->input->post('mothername'),
                'dob' => $this->input->post('dob'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'),PASSWORD_DEFAULT),
                'profile_image' => $image

            );

            $this->Auth_model->insertUser($data);

            // Flash message
            $this->session->set_flashdata('success','Signup Successful! Please login.');

            redirect('auth/login');
        }
    }


    // ================= LOGIN PAGE =================
    public function login(){
        $this->load->view('login');
    }


    // ================= LOGIN CHECK =================
    public function loginCheck(){

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Auth_model->checkLogin($email);

        if($user && password_verify($password,$user['password'])){

            $session = array(

                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'profile_image' => $user['profile_image'],
                'logged_in' => TRUE

            );

            $this->session->set_userdata($session);

            redirect('auth/dashboard');

        }else{

            $this->session->set_flashdata('error','Invalid Email or Password');

            redirect('auth/login');
        }
    }


    // ================= DASHBOARD =================
    // public function dashboard(){

    //     if(!$this->session->userdata('logged_in')){
    //         redirect('auth/login');
    //     }

    //     $this->load->view('dashboard');
    // }


    // DASHBOARD (default)
public function dashboard(){

    if(!$this->session->userdata('logged_in')){
        redirect('auth/login');
    }

    $data['page'] = 'dashboard'; // default page

    $this->load->view('dashboard', $data);
}

// USERS PAGE
// public function users(){

//     if(!$this->session->userdata('logged_in')){
//         redirect('auth/login');
//     }

//     $data['users'] = $this->Auth_model->getAllUsers();
//     $data['page'] = 'users';

//     $this->load->view('dashboard', $data);
// }


    // ================= LOGOUT =================
    public function logout(){

        $this->session->sess_destroy();

        $this->session->set_flashdata('success','Logout Successful');

        redirect('auth/login');
    }


      // ================= USERS LIST =================
// public function users(){

//     if(!$this->session->userdata('logged_in')){
//         redirect('auth/login');
//     }

//     $data['users'] = $this->Auth_model->getAllUsers();

//     $this->load->view('users_list', $data);
// }
public function users(){

    if(!$this->session->userdata('logged_in')){
        redirect('auth/login');
    }

    $data['users'] = $this->Auth_model->getAllUsers();
    $data['page'] = 'users'; // important

    $this->load->view('dashboard', $data);
}
//===============delete user========================
public function deleteUser($id){

    $this->Auth_model->deleteUser($id);

    redirect('auth/users');
}
//==============edit useer==============================
// public function editUser($id){

//     $data['user'] = $this->Auth_model->getUserById($id);

//     $this->load->view('edit_user', $data);
// }

// public function updateUser($id){

//     $data = array(
//         'name' => $this->input->post('name'),
//         'email' => $this->input->post('email')
//     );

//     $this->Auth_model->updateUser($id,$data);

//     redirect('auth/users');
// }


public function editUser($id){

    if(!$this->session->userdata('logged_in')){
        redirect('auth/login');
    }

    $data['user'] = $this->Auth_model->getUserById($id);
    $data['page'] = 'edit_user'; // MUST be this

    $this->load->view('dashboard', $data);
}
public function updateUser($id){

    $data = array(
        'name' => $this->input->post('name'),
        'email' => $this->input->post('email'),
        'password'=>$this->input->post('password')

    );

    $this->Auth_model->updateUser($id, $data);

    redirect('auth/users');
}
//======================add user===================
// public function addUser(){
//     $this->load->view('add_user');
// }

public function addUser(){

    if(!$this->session->userdata('logged_in')){
        redirect('auth/login');
    }

    $data['page'] = 'add_user';

    $this->load->view('dashboard', $data);
}

public function saveUser(){

    $data = array(
        'name' => $this->input->post('name'),
        'email' => $this->input->post('email'),
        'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
    );

    $this->Auth_model->insertUser($data);

    redirect('auth/users');
}

}