<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    session_start();
    if(isset($_SESSION['user'])){
    header('Location: thermal_imagers-list.php');
}
    if(isset($_POST['login'])){
       if($_POST['login']=='user'&&$_POST['password']=='111111'){
            $_SESSION['user']="user";
        }
        header('Location:thermal_imagers-list.php');
}
?>
<html>
    <head>
        <title>Content Management System</title>
        <meta charset="utf-8"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link href="../assets/style.css" rel="stylesheet"/>
    </head>
    <body>
        <div class="container">
            <h2>Система керування контентом</h2>
            <h1>Вхід</h1>
            <div class="mt-3">
                <form method="POST">
                    <p>
                    <input class="form-input" name="login" type="text" placeholder="Login" required/>
                    </p>
                    <p>
                    <input class="form-input" name="password" type="password" placeholder="Password" required/>
                    </p>
                    <input type="hidden" name="id" value="<?php echo $idContent;?>"/>
                    <p>
                    <button class="btn btn-success" type="submit">Додати</button>
                    </p>
                </form>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</html>