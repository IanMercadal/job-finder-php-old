<div class="current-content">
    <h3 class="border-bottom">Register</h3>

    <form class="mt-1" action="#" method="POST">
        <div class="flex-rows">
            <div class="w-100">
                <label for="name"><b>Name</b></label><br>
                <input class="w-100" type="text" name="name" value="Ian" placeholder="Your name">
            </div>
    
            <div class="w-100">
                <label for="surname"><b>Surname</b></label><br>
                <input class="w-100" type="text" name="surname" value="Mercadal" placeholder="Your surname">
            </div>
    
            <div class="w-100">
                <label for="email"><b>Email</b></label><br>
                <input class="w-100" type="email" name="email" value="email@email.es" placeholder="email@email.es">
            </div>
    
            <div class="w-100">
                <label for="password"><b>Password</b></label><br>
                <input class="w-100" type="password" name="password" value="ABCdef2025*">
            </div>
    
            <div class="w-100">
                <label for="repassword"><b>Repeat Password</b></label><br>
                <input class="w-100" type="password" name="repassword" value="ABCdef2025*">
            </div>
    
            <button class="bg-success mt-1" type="submit">Sing Up</button>
    
            <?php if (isset($error) && trim($error) != "") { ?> <p class="text-danger"><b>Error:</b> <?php echo $error ?></p> <?php } ?>
        </div>
    
        <div class="border-top mt-1">
            <a href="login.php">Do you already have an account?</a>
        </div>
    </form>
</div>
