<?php
require_once  '../models/BaseModel.php';
class Users extends BaseModel{
    //all attributes must be private and make setter and getter
protected $table = 'users'; 

    public $id;
    public $name;
    public $email;
    public $password;
    public $role;
}

?>