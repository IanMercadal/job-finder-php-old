<div class="overlay-menu hidden">
    <div class="flex-list-row justify-content-between align-items-center border-bottom-white w-100">
        <h2 class="mobile-menu-title text-white p-2">Menu</h2>

        <div onclick="displayMenu('hide')">
            <svg  xmlns="http://www.w3.org/2000/svg" width="40" height="40"  viewBox="0 0 24 24"  fill="none"  stroke="#eeeeee"  stroke-width="1"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
        </div>
    </div>

    <div class="overlay-menu-links w-100 gap-2">
        <div class="flex-list-row align-items-center gap-2 ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-home">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
           </svg>
            <a href="index.php" class="mobile-menu-links p-1">Home</a>
        </div>
        <div class="flex-list-row align-items-center gap-2 ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-briefcase-2">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-9z" />
                <path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" />
           </svg>
            <a href="jobs.php" class="mobile-menu-links p-1">Jobs</a>
        </div>

        <?php if(isset($_SESSION['login_successful'])) { ?>
        <div class="flex-list-row align-items-center gap-2 ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-cv">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                <path d="M11 12.5a1.5 1.5 0 0 0 -3 0v3a1.5 1.5 0 0 0 3 0" />
                <path d="M13 11l1.5 6l1.5 -6" />
           </svg>
            <a href="profile.php" class="mobile-menu-links p-1">Profile</a>
        </div>
        <?php } ?>

        <?php if(isset($_SESSION['login_successful'])) { ?>
        <div class="flex-list-row align-items-center gap-2 ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-list-check">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3.5 5.5l1.5 1.5l2.5 -2.5" />
                <path d="M3.5 11.5l1.5 1.5l2.5 -2.5" />
                <path d="M3.5 17.5l1.5 1.5l2.5 -2.5" />
                <path d="M11 6l9 0" />
                <path d="M11 12l9 0" />
                <path d="M11 18l9 0" />
           </svg>
            <a href="candidatures.php" class="mobile-menu-links p-1">Candidatures</a>
        </div>
        <?php } ?>

        <div class="flex-list-row align-items-center gap-2 ml-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chart-cohort">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 9h18v-6h-18v18h6v-18" />
                <path d="M3 15h12v-12" />
           </svg>
            <a href="companies.php" class="mobile-menu-links p-1">Companies</a>
        </div>

        <?php if(!isset($_SESSION['login_successful'])) { ?>
            <div class="flex-list-row align-items-center gap-2 ml-2">
                <svg xmlns='http://www.w3.org/2000/svg' width='34' height='34' viewBox='0 0 24 24' fill='none' stroke='#eeeeee' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-logout'>
                    <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                    <path d='M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2' />
                    <path d='M9 12h12l-3 -3' />
                    <path d='M18 15l3 -3' />
                </svg>
            </svg>
                <a class='mobile-menu-links bg-light-success w-50 p-1' href='login.php'>Log In</a>
            </div>
        <?php } ?>

        <?php if(isset($_SESSION['login_successful'])) { ?>
            <div class="flex-list-row align-items-center gap-2 ml-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#eeeeee" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-logout">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" />
                    <path d="M9 12h12l-3 -3" />
                    <path d="M18 15l3 -3" />
            </svg>
            <a href="#" class="mobile-menu-links bg-danger w-50 p-1">Log Out</a>
            </div>
        <?php } ?>


    </div>
</div>