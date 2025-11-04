<?php
    header('Content-Type: text/html; charset=UTF-8');
    $host="127.0.0.1";
    $db_user = "root";
    $db_pass = "apmsetup";
    $db_name = "login";

    $conn = mysqli_connect($host,$db_user,$db_pass,$db_name);

    if(!$conn){
        die("db 연결 실패".mysqli_connect_error());
    }
    

    if($_SERVER["REQUEST_METHOD"] == "POST"){


        $user_id = $_POST['username'];
        $user_pass = $_POST['password'];

        $sql = "select * from member where user_id = '$user_id' and user_pass = '$user_pass'";

        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) === 1){
            echo "<h1>로그인 성공!</h1>";
            echo "<p>환영합니다.";
                
        }
        else{
            echo "<h1>로그인 실패</h1>";
            echo "<p>아이디 또는 비밀번호가 일치하지 않습니다.</p>";
            echo "<p>다시 시도해 주세요.</p>";
        }
    }

?>