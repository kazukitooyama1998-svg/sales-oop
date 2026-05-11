<?php
    require_once "Database.php";

    #contains the logic, functions (CRUD)
    class User extends Database {

        # CREATE
        public function store($request){ //equivalent to $_POST[]
            $first_name     = $request['first_name']; //　equivalent to $_POST['first_name']
            $last_name      = $request['last_name'];
            $username       = $request['username'];
            $password       = $request['password'];

            $password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (`first_name`,`last_name`,`username`,`password`)
                    VALUES ('$first_name','$last_name','$username','$password')";
            
            if($this->conn->query($sql)){
                header('location: ../views'); // go to index.php
                exit;
            }
            else {
                die('Error creating the user: ' . $this->conn->error);
            }
        }

        public function login($request){
            $username = $request['username'];
            $password = $request['password'];

            $sql = "SELECT * FROM users WHERE username = '$username'";

            $result = $this->conn->query($sql);

            #Check the username.
            if($result->num_rows == 1){
                #Check if the password is correct
                $user = $result->fetch_assoc();

                // 入力されたパスワードを同じ方式でハッシュ化して比較するのでpassword_hashが使用されていても正常に比較できます。
                if(password_verify($password, $user['password'])){
                    // Create session variables for future use.
                    // ログインしたユーザー情報を「セッション（一時保存先のサーバー）」に保存している処理。＊＊DBとは別物＊＊
                    session_start();
                    $_SESSION['id']           = $user['id'];
                    $_SESSION['username']     = $user['username'];
                    $_SESSION['full_name']    = $user['first_name'] ." " . $user['last_name'];

                    header('location: ../views/dashboard.php');
                    exit;
                }
                else {
                    die('Password is incorrect.');
                }
            }
            // 同じ UsernameがDB上に保存されている場合このエラー表示が表示されます。
            else {
                die('Username not found.');
            }
        }

        public function logout(){
            session_start();
            session_unset();
            session_destroy();

            header("location: ../views");
            exit;
        }

    }
?>