<div class="current-content">
    <h3 class="border-bottom"><?php echo $template_title ?></h3>
    <div class="flex-list-column justify-content">

        <h3><?php echo $template_message ?></h3>

        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="#3C847C"
            stroke-width="1" stroke-linecap="round" stroke-linejoin="round"
            class="icon icon-tabler icons-tabler-outline icon-tabler-progress-check">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M10 20.777a8.942 8.942 0 0 1 -2.48 -.969" />
            <path d="M14 3.223a9.003 9.003 0 0 1 0 17.554" />
            <path d="M4.579 17.093a8.961 8.961 0 0 1 -1.227 -2.592" />
            <path d="M3.124 10.5c.16 -.95 .468 -1.85 .9 -2.675l.169 -.305" />
            <path d="M6.907 4.579a8.954 8.954 0 0 1 3.093 -1.356" />
            <path d="M9 12l2 2l4 -4" />
        </svg>

        <?php
        if ($template_title == "Register") {
        ?>
            <a href="login.php"><button class="bg-success mb-1">Login</button></a>
        <?php
        }

        if ($template_title == "Login") {
            ?>
                <a href="index.php"><button class="bg-success mb-1">Home</button></a>
            <?php
        }
        ?>
    </div>
</div>