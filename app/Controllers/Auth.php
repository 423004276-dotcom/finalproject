<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $model = new UserModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        // Send welcome email
        $emailService = \Config\Services::email();

        $emailService->setTo($data['email']);
        $emailService->setSubject('Welcome to Final Project!');
        $emailService->setMessage('
            <h2>Welcome, ' . esc($data['name']) . '!</h2>
            <p>Thank you for registering to our Final Project application.</p>
            <p>You can now login using your email and password.</p>
            <br>
            <p>Best regards,<br>Final Project Team</p>
        ');
        $emailService->setAltMessage('Welcome ' . $data['name'] . '! Thank you for registering.');

        if ($emailService->send()) {
            log_message('info', 'Welcome email sent to: ' . $data['email']);
        } else {
            log_message('error', 'Email failed: ' . $emailService->printDebugger(['headers']));
        }

        return redirect()->to('/login')->with('success', 'Registration successful! Check your email.');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $model = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid email or password.');
        }

        session()->set('user', $user);
        return redirect()->to('/dashboard')->with('success', 'Welcome back!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}