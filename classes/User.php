<?php

require_once "Database.php";

class User extends Database
{
    // ユーザー登録 (Registration)
    public function store($request)
    {
        $first_name = $request['first_name'];
        $last_name  = $request['last_name'];
        $username   = $request['username'];
        $password   = $request['password'];

        // パスワードのハッシュ化
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (`first_name`, `last_name`, `username`, `password`)
                VALUES ('$first_name', '$last_name', '$username', '$password')";

        if ($this->conn->query($sql)) {
            // 登録後はログイン画面へ移動
            header('location: ../views/login.php');
            exit;
        } else {
            die('Error creating the user: ' . $this->conn->error);
        }
    }

    // ログイン (Login)
    public function login($request)
    {
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $this->conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // パスワード照合
            if (password_verify($password, $user['password'])) {
                // セッション開始
                session_start();
                $_SESSION['id']        = $user['id'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                // ログイン後は商品一覧（ダッシュボード）へ移動
                header('location: ../views/dashboard.php');
                exit;
            } else {
                die('Password is incorrect');
            }
        } else {
            die('Username not found.');
        }
    }

    // ログアウト (Logout)
    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();

        header('location: ../views/login.php');
        exit;
    }

    // 特定のユーザー情報を取得（プロフィール用）
    public function getUser($id)
    {
        $sql = "SELECT * FROM users WHERE id = $id";

        if ($result = $this->conn->query($sql)) {
            return $result->fetch_assoc();
        } else {
            die('Error retrieving the user: ' . $this->conn->error);
        }
    }
}