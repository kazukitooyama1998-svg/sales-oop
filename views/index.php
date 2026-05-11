<?php require_once "../views/register.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- fontawesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-light">
    <div style="height: 100vh;">
        <div class="row h-100 m-0">
            <div class="card my-auto mx-auto" style="width: 35%;">
                
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-center align-items-center gap-2">
                    <span class="text-primary fw-bold fs-1">LOGIN</span>
                    <i class="fa-solid fa-arrow-right-to-bracket text-primary fs-1"></i>
                </div>

                <div class="card-body">

                    <form action="../actions/login.php" method="post">
                        <div class="mb-3 d-flex align-items-center">
                            <label for="username" class="form-label px-2">Username</label>
                            <input type="text" name="username" id="username" class="form-control fw-bold" required autofocus>
                        </div>

                        <div class="mb-3 d-flex align-items-center">
                            <label for="password" class="form-label px-2">Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Log in</button>
                    </form>

                    <!-- ✔ モーダルを開くボタン -->
                    <div class="text-center mt-3">
                        <button type="button"
                                class="btn btn-danger text-white w-50"
                                data-bs-toggle="modal"
                                data-bs-target="#registerModal">
                            Create Account
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>