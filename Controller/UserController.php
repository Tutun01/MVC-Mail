<?php

namespace CAS_29\Controller;

use CAS_29\Models\User;
use CAS_29\Services\MailService;
use CAS_29\Services\SessionService;

class UserController extends SessionService
{
    public function login(array $data) 
    {

        if(!isset($data['email']))
        {
            die("Enter username");
        }

         if(!isset($data['password']))
        {
            die("Enter password");
        }

        $userModel = new User();
        if(!$userModel->userExists($data['email']))
        {
            die("User exist");
        }

        $user = $userModel->getUserByUsername($data['email']);
        
            if(!password_verify($data['password'], $user['password']))
            {
                die ("The passwords are not the same");
            }
        
        $this->setSession('user_id', $user['ID'])->setSession('loggedIn', 'true');
       
        
        
    }

    public function register():void     
    {

        $email    = $_POST['email']   ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm']  ?? '';

        $email = trim($email);

        if ($email === '')
        {
            die("Enter email");
        }

         if ($password === '' || $confirm === '') 
        {
            die("Enter password");
        }
        
         if ($password !== $confirm) 
        { 
            die("The passwords are not the same");
        }

        $userModel = new User();

        if ($userModel->userExists($email))
        {
            die("User exists!");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userModel->addNewUser($email, $hash);

        $mailService = new MailService();
        $mailService->sendMail("Registration successful", "You have successfully registered.");
        
    }


}