<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends CrudController
{
    public function __construct()
    {
        $this->model = new User();

        $this->fields = ['name', 'email', 'password', 'role'];

        $this->rules = [
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'nullable|min:6',
            'role'     => 'required',
        ];

        $this->viewPath = 'owner.users';
        $this->routeName = 'owner.users';
    }
}
