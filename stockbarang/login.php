<?php
require 'function.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cekdatabase = mysqli_query($conn, "SELECT * FROM login where email='$email' and password='$password'");
    $hitung = mysqli_num_rows($cekdatabase);
    
    if($hitung>0){
        $_SESSION['log'] = 'true';
        header('location:index.php');
    } else {
        $error = 'Email atau password salah!';
    };
};

if(!isset($_SESSION['log'])){

} else {
     header('location:index.php');
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Login admin stock barang" />
        <meta name="author" content="" />
        <title>Login Admin - Stock Barang</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
        <style>
            body.bg-primary {
                background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
                font-family: 'Montserrat', sans-serif;
            }
            .login-logo {
                width: 80px;
                margin-bottom: 20px;
            }
            .login-title {
                font-weight: 700;
                font-size: 2rem;
                color: #224abe;
            }
            .login-desc {
                color: #6c757d;
                margin-bottom: 20px;
            }
            .card {
                border-radius: 1rem;
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
                animation: fadeIn 1s;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .form-control:focus {
                border-color: #224abe;
                box-shadow: 0 0 0 0.2rem rgba(34, 74, 190, 0.25);
            }
            .error-message {
                color: #e74a3b;
                background: #f8d7da;
                border: 1px solid #f5c6cb;
                border-radius: 0.5rem;
                padding: 10px;
                margin-bottom: 15px;
                text-align: center;
            }
        </style>
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header text-center bg-white border-0">
                                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="login-logo" alt="Logo">
                                        <div class="login-title">Stock Barang</div>
                                        <div class="login-desc">Silakan login untuk masuk halman admin</div>
                                    </div>
                                    <div class="card-body">
                                        <?php if(isset($error)){ ?>
                                            <div class="error-message"><?php echo $error; ?></div>
                                        <?php } ?>
                                        <form method="post">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="email" id="inputEmail" type="email" placeholder="name@example.com" required autofocus />
                                                <label for="inputEmail"><i class="fas fa-envelope"></i> Email address</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="password" id="inputPassword" type="password" placeholder="Password" required />
                                                <label for="inputPassword"><i class="fas fa-lock"></i> Password</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <button class="btn btn-primary w-100 py-2" name="login">Login</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
