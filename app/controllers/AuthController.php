<?php
require_once '../../../core/Database.php';
require_once '../../models/User.php';
class AuthController
{
    protected $db;
    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function register(User $user)
    {
        $email = $user->getEmail();
        $checkQuery = "select * from users where email='$email'";
        $checkResult = $this->db->select($checkQuery);
        if ($checkResult && count($checkResult) > 0) {
            return false;
        }
        $name = $user->getName();
        $password = password_hash($user->getPassword(), PASSWORD_DEFAULT);
        $insertQuery = "insert into users(name,email,password) values ('$name','$email','$password')";

        return $this->db->insert($insertQuery);
    }
    public function login($email, $password)
    {
        $query = "select * from users where email='$email'";
        $queryResult = $this->db->select($query);

        if ($queryResult && count($queryResult) > 0) {
            $user = $queryResult[0];
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                return true;
            }
        }
        return false;
    }
}
