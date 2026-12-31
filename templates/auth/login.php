<div class="current-content">
    <h3 class="border-bottom">Login</h3>

    <form class="mt-1" action="#" method="POST">
        <div class="flex-rows">
            <div class="w-100">
                <label for=""><b>Email</b></label><br>
                <input class="w-100" name="email" type="email" value="email@email.es">
            </div>

            <div class="w-100">
                <label for=""><b>Password</b></label><br>
                <input class="w-100" name="password" type="password" value="ABCdef2025*">
            </div>

            <?php
            if (isset($error) && trim($error) != "") {
            ?>
                <p class="text-danger mt-1"><b>Error:</b> <?php echo $error ?></p>
            <?php
            }
            ?>

            <button class="mt-2 bg-success">Sing In</button>
        </div>

        <div class="border-top mt-2">
            <a href="register.php">Do you want to create an account?</a>
        </div>
    </form>

</div>