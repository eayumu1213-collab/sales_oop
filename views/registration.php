<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>Registration</title>
</head>
<body class="bg-light">
    <div style="height: 100vh;">
        <div class="row h-100 m-0">
            <div class="card w-50 my-auto mx-auto border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 text-center">
                    <h1 class="display-4 fw-bold text-danger">
                        <i class="fa-solid fa-user-plus"></i> Registration
                    </h1>
                </div>
                <div class="card-body">
                    <form action="../actions/register.php" method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first-name" class="form-label text-secondary">First Name</label>
                                <input type="text" name="first_name" id="first-name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last-name" class="form-label text-secondary">Last Name</label>
                                <input type="text" name="last_name" id="last-name" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold">Username</label>
                            <input type="text" name="username" id="username" class="form-control fw-bold" required>
                        </div>

                        <div class="mb-5">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" name="password" id="password" class="form-control" minlength="8" aria-describedby="password-info" required>
                            <div class="form-text" id="password-info">
                                Password must be at least 8 characters long.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold" name="btn_register">Register</button>
                    </form>
                    

                </div>
            </div>
        </div> 
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>