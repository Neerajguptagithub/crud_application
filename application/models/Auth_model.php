<?php

class Auth_model extends CI_Model{

    public function insertUser($data){

        return $this->db->insert('users',$data);

    }

    public function checkLogin($email){

        return $this->db->get_where('users',['email'=>$email])->row_array();

    }


    // Get all users
public function getAllUsers(){
    return $this->db->get('users')->result_array();
}

// Delete user
public function deleteUser($id){
    return $this->db->delete('users', array('id'=>$id));
}

// Get single user
public function getUserById($id){
    return $this->db->get_where('users', array('id'=>$id))->row_array();
}

// Update user
public function updateUser($id,$data){
    $this->db->where('id',$id);
    return $this->db->update('users',$data);
}

}