<?php

class Session
{
    private $signed_in = false;
    public $user_id;
    public $count;
    public $message;
    public $stay;
    public $user_email;

    function __construct()
    {
        @session_start();
        $this->visitor_count();
        $this->check_the_login();
        $this->check_message();
    }

    public function message($msg = "")
    {
        if(!empty($msg))
        {
            $_SESSION['message'] = $msg;
        } else {
            return $this->message;
        }
    }

    public function check_message()
    {
        if(isset($_SESSION['message']))
        {
            $this->message = $_SESSION['message'];
            unset($_SESSION['message']);
        } else {
            $this->message = "";
        }
    }

    public function visitor_count()
    {
        if(isset($_SESSION['count'])) {
            return $this->count = $_SESSION['count']++;
        } else {
            return $_SESSION['count'] = 1;
        }
    }

    private function check_the_login()
    {
        if (isset($_SESSION['user_id'])) {
            $this->user_id = $_SESSION['user_id'];
            $this->signed_in = true;
        } elseif (isset($_SESSION['id'])) {
            $this->user_id = $_SESSION['id'];
            $this->signed_in = true;
        } else {
            unset($this->user_id);
            $this->signed_in = false;
        }
    }
    // private function check_the_login()
    // {
    //     if(isset($_SESSION['id'])) {
    //         $this->user_id = $_SESSION['id'];
    //         $this->signed_in = true;
    //     } else {
    //         unset($this->user_id);
    //         $this->signed_in = false;
    //     }
    // }

    public function is_signed_in()
    {
        return $this->signed_in;
    }

    public function login($user) {
        // if($user) {
        //     $this->id = $_SESSION['id'] = $user->id;
        //     // $_SESSION['designation'] = $user->designation;
        //     $this->signed_in = true;
        // } else {
        //     die();
        // }
        if ($user) {
            if (isset($user->id)) {
                // Đây là admin
                $this->user_id = $_SESSION['id'] = $user->id;
                // $_SESSION['user_type'] = 'admin';
            } elseif (isset($user->user_id)) {
                // Đây là user thường
                $this->user_id = $_SESSION['user_id'] = $user->user_id;
                $_SESSION['user_email'] = $user->user_email;
                // $_SESSION['user_type'] = 'client';
            }
            $this->signed_in = true;
        } else {
            die("Login failed.");
        }
    }
    
    public function logout()
    {
        unset($_SESSION['id']);
        unset($this->id);
        $this->signed_in = false;
    }

}
$session = new Session();
$message = $session->message();
?>