<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>Login</title>
</head>
<body class="bg-light">
    <div style="height: 100vh;">
        <div class="row h-100 m-0">
            <div class="card w-25 my-auto mx-auto border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 text-center">
                    <h1 class="display-4 fw-bold text-primary">
                        LOGIN <i class="fa-solid fa-right-to-bracket"></i>
                    </h1>
                </div>
                <div class="card-body">
                    <form action="../actions/login.php" method="post">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label text-secondary">Username</label>
                            <input type="text" name="username" id="username" class="form-control" required autofocus>
                        </div>

                        <div class="mb-5">
                            <label for="password" class="form-label text-secondary">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" name="btn_login">Login</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="registration.php" class="btn btn-danger btn-sm text-white w-75">Create an Account</a>
                    </div>
                </div>
            </div>
        </div> 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>