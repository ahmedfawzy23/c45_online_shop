<?php

namespace Classes;

require_once 'Helpers/Session.php';

use Classes\Helpers\Session;

class Admin extends DB
{

    public function attempt($email, $password)
    {
        $stmt = $this->conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            Session::set('admin', $admin);
            Session::set('is_admin', true);
            return $admin;
        }

        return false;
    }

    public function logout()
    {
        Session::remove('admin');
        Session::remove('is_admin');
    }

    public function isAdmin()
    {
        return Session::get('is_admin');
    }
}
