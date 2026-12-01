<!DOCTYPE html>
<html lang="en" data-bs-theme="auto">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Inter" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Plus+Jakarta+Sans" rel="stylesheet">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">

    <style>
        * {
            /* font-family: 'Poppins'; */
            /* font-family: 'Plus Jakarta Sans'; */
        }

        .form-control {
            border-radius: 8px !important;
        }

        .form-label {
            font-family: 'Plus Jakarta Sans';
            font-size: 16px;
            font-weight: 500;
            line-height: 16px;
            letter-spacing: 0em;
            text-align: left;
        }

        #boxFormLogin {
            min-width: 500px;
            box-shadow: 0px 4px 22px rgba(0, 0, 0, 0.5);
            padding: 50px;
        }

        #txtTitle {
            color: #101012;
            font-family: 'Plus Jakarta Sans';
            font-size: 28px;
            font-weight: 700;
            line-height: 28px;
            letter-spacing: 0em;
            text-align: left;
        }

        #btnLogin {
            background-color: #007DFA !important;
            color: #FFFFFF !important;

            font-family: 'Plus Jakarta Sans';
            font-size: 16px;
            font-weight: 700;
            line-height: 16px;
            letter-spacing: 0em;
        }

        #txtCopy {
            color: #5A5A5D80 !important;
            font-family: 'Plus Jakarta Sans';
            font-size: 14px;
            font-weight: 500;
            line-height: 14px;
            letter-spacing: 0em;
            text-align: center;
        }

        .txtInput {
            color: #5A5A5D !important;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center">
    <div class="bg-white rounded" id="boxFormLogin">
        <div class="fs-3 fw-bold text-center mb-4" id="txtTitle">Silahkan login</div>
        <form id="formLogin">
            <div class="mb-3">
                <label for="inputUsername" class="form-label">Username</label>
                <input type="text" class="form-control txtInput" id="inputUsername" name="username"
                    placeholder="Enter your username">
            </div>
            <div class="mb-4">
                <label for="inputPassword" class="form-label">Password</label>
                <input type="password" class="form-control txtInput" id="inputPassword" name="password"
                    placeholder="Enter your password">
            </div>
            <button type="submit" class="btn btn-primary w-100 p-3" id="btnLogin">Login now</button>
        </form>
    </div>
    <script src="node_modules/jquery/dist/jquery.min.js"></script>
    <script src="node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/login.js"></script>
</body>

</html>