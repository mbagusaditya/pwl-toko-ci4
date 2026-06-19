<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class LoginController extends BaseController
{
    public function __construct()
    {
        helper("form");
    }

    public function index()
    {
        return view("pages/auth/login", [
            "title" => "Login",
        ]);
    }

    public function store()
    {
        $validator = service("validation");

        $username = request()->getVar("username");
        $password = request()->getVar("password");

        $validator->setRules([
            "username" => "required",
            "password" => "required",
        ]);

        if (!$validator->run(compact("username", "password"))) {
            return redirect()->back()->withInput();
        }

        $user = new User()->where("username", $username)->first();

        if (!$user) {
            session()->setFlashdata("error", "User tidak ditemukan");

            return redirect()->back()->withInput();
        }

        if ($user["password"] !== md5($password)) {
            session()->setFlashdata("error", "Username dan Password salah");

            return redirect()->back()->withInput();
        }

        session()->set("auth", [
            "id" => $user["id"],
            "username" => $user["username"],
            "role" => $user["role"],
            "isLoggedIn" => true,
        ]);

        return redirect()->to(base_url("/"));
    }
}
