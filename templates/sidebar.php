<div class='sidebar'>

     <div class='sidebar-top'>
          <!-- user-profile -->
          <div class='sidebar-header flex-list-row justify-content-between border-bottom align-items-center'>
               <?php if(isset($_SESSION['login_successful'])) { ?>
                    <img src='./images/profile.png' class='profile-image-small rounded' alt=''>
                    <h3><?php echo $_SESSION['user']['name'] . ' ' . $_SESSION['user']['surname'] ?></h3>
               <?php } else { ?>
                    <h3>Welcome, unloged!</h3>
               <?php } ?>
          </div>

           <!-- link -->
          <div class='sidebar-body'>
               <div class='sidebar-link border-bottom <?php echo $file == 'index' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-home'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M5 12l-2 0l9 -9l9 9l-2 0' />
                         <path d='M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7' />
                         <path d='M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6' />
                    </svg>
                    <a href='index.php'>Home</a>
               </div>
               <div class='sidebar-link border-bottom <?php echo $file == 'jobs' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-briefcase-2'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-9z' />
                         <path d='M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2' />
                    </svg>
                    <a href='jobs.php'>Jobs</a>
               </div>

               <?php if(isset($_SESSION['login_successful'])) { ?>
               <div class='sidebar-link border-bottom <?php echo $file == 'profile' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-file-cv'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M14 3v4a1 1 0 0 0 1 1h4' />
                         <path d='M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z' />
                         <path d='M11 12.5a1.5 1.5 0 0 0 -3 0v3a1.5 1.5 0 0 0 3 0' />
                         <path d='M13 11l1.5 6l1.5 -6' />
                    </svg>
                    <a href='profile.php'>Profile</a>
               </div>
               <?php } ?>

               <?php if(isset($_SESSION['login_successful'])) { ?>
               <div class='sidebar-link border-bottom <?php echo $file == 'company_profile' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-building'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M3 21l18 0' />
                         <path d='M9 8l1 0' />
                         <path d='M9 12l1 0' />
                         <path d='M9 16l1 0' />
                         <path d='M14 8l1 0' />
                         <path d='M14 12l1 0' />
                         <path d='M14 16l1 0' />
                         <path d='M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16' />
                    </svg>
                    <a href='company_profile.php'>Edit Copmany</a>
               </div>
               <?php } ?>

               <?php if(isset($_SESSION['login_successful'])) { ?>
                    <div class='sidebar-link border-bottom <?php echo $file == 'create_job' ? 'active' : ''  ?>'>
                         <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-file-plus'>
                              <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                              <path d='M14 3v4a1 1 0 0 0 1 1h4' />
                              <path d='M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z' />
                              <path d='M12 11l0 6' />
                              <path d='M9 14l6 0' />
                         </svg>
                         <a href='create_job.php'>Create Job</a>
                    </div>
               <?php } ?>

               <?php if(isset($_SESSION['login_successful'])) { ?>
               <div class='sidebar-link border-bottom <?php echo $file == 'candidatures' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-list-check'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M3.5 5.5l1.5 1.5l2.5 -2.5' />
                         <path d='M3.5 11.5l1.5 1.5l2.5 -2.5' />
                         <path d='M3.5 17.5l1.5 1.5l2.5 -2.5' />
                         <path d='M11 6l9 0' />
                         <path d='M11 12l9 0' />
                         <path d='M11 18l9 0' />
                    </svg>
                    <a href='candidatures.php'>Candidatures</a>
               </div>
               <?php } ?>
               
               <div class='sidebar-link border-bottom <?php echo $file == 'companies' ? 'active' : ''  ?>'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-chart-cohort'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M3 9h18v-6h-18v18h6v-18' />
                         <path d='M3 15h12v-12' />
                    </svg>
                    <a href='companies.php'>Companies</a>
               </div>

               <?php if(!isset($_SESSION['login_successful'])) { ?>
               <div class='sidebar-link border-bottom bg-light-success'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' viewBox='0 0 24 24' fill='none' stroke='#eeeeee' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-logout'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2' />
                         <path d='M9 12h12l-3 -3' />
                         <path d='M18 15l3 -3' />
                    </svg>
                    <a class='text-white' href='login.php'>Log In</a>
               </div>
               <?php } ?>

               <?php if(isset($_SESSION['login_successful'])) { ?>
               <div class='sidebar-link border-bottom bg-danger'>
                    <svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' viewBox='0 0 24 24' fill='none' stroke='#eeeeee' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-logout'>
                         <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                         <path d='M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2' />
                         <path d='M9 12h12l-3 -3' />
                         <path d='M18 15l3 -3' />
                    </svg>
                    <a class='text-white' href='log_out.php'>Log Out</a>
               </div>
               <?php } ?>
          </div>
     </div>
</div>