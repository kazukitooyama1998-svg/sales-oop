<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

    <!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 35%;">

        <form class="modal-content" action="../actions/register.php" method="post">

            <!-- Header -->
            <div class="modal-header bg-white border-0 position-relative d-flex align-items-center justify-content-center">
                <i class="fa-solid fa-user-plus text-danger fs-3 me-2"></i>
                <span class="modal-title text-danger fs-3 mb-0">REGISTER</span>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">

                <div class="row mb-3 d-flex">
                    <div class="col">
                        <label for="first-name" class="form-label me-2 mb-0">First Name</label>
                    </div>
                    <div class="col">
                        <label for="last-name" class="form-label mb-0">Last Name</label>
                    </div>
                </div>

                <div class="row mb-3 d-flex">
                    <div class="col">
                        <input type="text" name="first_name" id="first-name" class="form-control" required autofocus>
                    </div>
                    <div class="col">
                        <input type="text" name="last_name" id="last-name" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control fw-bold" maxlength="15" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" minlength="8" aria-describedby="password-info" required>

                    <div class="form-text" id="password-info">
                        Password must be at least 8 characters long.
                    </div>
                </div>

                <div class="mb-5">
                    <button type="submit" class="btn btn-danger w-100">
                        Register
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<!-- script cdn -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>