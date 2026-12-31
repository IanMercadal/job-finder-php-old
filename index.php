<?php
require_once './templates/header.php';
?>

<div class='current-content'>
    <h3 class='border-bottom'>Home</h3>

    <?php require_once './templates/banner.html'; ?>

    <p class='mt-2'>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Accusantium deleniti recusandae et autem suscipit molestias beatae exercitationem velit veritatis assumenda repellat distinctio iste perferendis porro, iusto, commodi perspiciatis quae harum?</p>

    <div class='grid-gallery mt-2'>
        <div class='service-card'>
            <div class='flex-list-row justify-center mb-1'>
                <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-users'>
                    <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                    <path d='M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0' />
                    <path d='M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2' />
                    <path d='M16 3.13a4 4 0 0 1 0 7.75' />
                    <path d='M21 21v-2a4 4 0 0 0 -3 -3.85' />
                </svg>
            </div>
            <div class='service-title text-center'>USERS</div>
            <div class='service-description'>
                Lorem ipsum Sunt cupidatat <br>
                reprehenderit cillum reprehenderit <br>
                incididunt consequat
            </div>
        </div>

        <div class='service-card'>
            <div class='flex-list-row justify-center mb-1'>
                <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-device-tablet-search'>
                    <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                    <path d='M11.5 21h-5.5a1 1 0 0 1 -1 -1v-16a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v7' />
                    <path d='M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0' />
                    <path d='M20.2 20.2l1.8 1.8' />
                </svg>
            </div>
            <div class='service-title text-center'>Companies</div>
            <div class='service-description'>
                Lorem ipsum Sunt cupidatat <br>
                reprehenderit cillum reprehenderit <br>
                incididunt consequat
            </div>
        </div>

        <div class='service-card'>
            <div class='flex-list-row justify-center mb-1'>
                <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='#3C847C'stroke-width='1.25' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-briefcase-2'>
                    <path stroke='none' d='M0 0h24v24H0z' fill='none' />
                    <path d='M3 9a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-9z' />
                    <path d='M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2' />
                </svg>
            </div>
            <div class='service-title text-center'>Jobs</div>
            <div class='service-description'>
                Lorem ipsum Sunt cupidatat <br>
                reprehenderit cillum reprehenderit <br>
                incididunt consequat
            </div>
        </div>
    </div>

    <div class='flex-list-column mt-4'>
        <h2 class='mt-1'>Take a look to our website!</h2>
    </div>
</div>

<?php require_once './templates/footer.php';
