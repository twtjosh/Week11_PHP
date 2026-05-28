<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $name = '';

        if ($this->request->getMethod() === 'POST') {
            $name = $this->request->getPost('name') ?? '';
        }

        return view('profile_form', [
            'name' => $name,
        ]);
    }
}
