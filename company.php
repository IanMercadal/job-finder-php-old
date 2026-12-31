<?php
require_once './templates/header.php';
?>


<div class="current-content">
    <h3 class="border-bottom">Company Name</h3>
    <div class="banner-medium"></div>

    <div class="flex-list-column">
        <div class="flex-item border-none">
            <div class="flex-item-column">
                <div class="grid-form">
                    <div class="flex-list-row align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-building-estate">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 21h18" />
                            <path d="M19 21v-4" />
                            <path d="M19 17a2 2 0 0 0 2 -2v-2a2 2 0 1 0 -4 0v2a2 2 0 0 0 2 2z" />
                            <path d="M14 21v-14a3 3 0 0 0 -3 -3h-4a3 3 0 0 0 -3 3v14" />
                            <path d="M9 17v4" />
                            <path d="M8 13h2" />
                            <path d="M8 9h2" />
                        </svg>
                        <p><b>Founded:</b> 12/06/2025</p>
                    </div>


                    <div class="flex-list-row align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-pin">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M15 4.5l-4 4l-4 1.5l-1.5 1.5l7 7l1.5 -1.5l1.5 -4l4 -4" />
                            <path d="M9 15l-4.5 4.5" />
                            <path d="M14.5 4l5.5 5.5" />
                        </svg>
                        <p><b>Location:</b> Praga</p>
                    </div>

                    <div class="flex-list-row align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                        </svg>
                        <p><b>Employees:</b> 35</p>
                    </div>

                    <div class="flex-list-row align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-world">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                            <path d="M3.6 9h16.8" />
                            <path d="M3.6 15h16.8" />
                            <path d="M11.5 3a17 17 0 0 0 0 18" />
                            <path d="M12.5 3a17 17 0 0 1 0 18" />
                        </svg>
                        <p><b>Sector:</b> Tourism</p>
                    </div>
                </div>

                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Itaque aperiam suscipit eaque necessitatibus dicta nostrum quae vero natus iure impedit, debitis libero! Odio illo molestiae provident enim pariatur itaque dolore!
                    Quasi officia asperiores laborum quam voluptatem optio consequuntur, aspernatur adipisci sint ullam modi aut quae, quo ratione pariatur laudantium aliquid quia libero! Maiores sequi facere sint laboriosam blanditiis doloremque fuga?</p>
            </div>
        </div>
    </div>

    <div class="company-jobs flex-list-column align-items-left shadow p-1">
        <h3>Company jobs (4)</h3>
        <div class="flex-list-row flex-wrap w-100" id="job-list">
            <a href="job.php" class="flex-item flex-item-gradient">
                <div class="flex-item-header">
                    <h4>Full Stack Developer</h4>
                </div>
            </a>
            <a href="job.php" class="flex-item flex-item-gradient">
                <div class="flex-item-header">
                    <h4>Full Stack Developer</h4>
                </div>
            </a>
            <a href="job.php" class="flex-item flex-item-gradient">
                <div class="flex-item-header">
                    <h4>Full Stack Developer</h4>
                </div>
            </a>
            <a href="job.php" class="flex-item flex-item-gradient">
                <div class="flex-item-header">
                    <h4>Full Stack Developer</h4>
                </div>
            </a>
        </div>
    </div>
</div>

<?php require_once './templates/footer.php';
