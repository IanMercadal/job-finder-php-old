<?php
require_once './templates/header.php';
?>


<div class='current-content'>
    <h3 class='border-bottom'>Company Name</h3>

    <div class='flex-list-column shadow' id='job-card'>
        <div class='flex-item border-none'>
            <div class='flex-item-header flex-wrap'>
                <h4 class='major-h4'>Full Stack Developer</h4>
                <div class='alert alert-success'>
                    <p>Active</p>
                </div>
            </div>

            <div class='flex-item-column'>
                <p class='text-underline'><b>Job Info</b></p>
                <div class='flex-list-row'>
                    <p><b>Created:</b> 12/06/2025 |</p>
                    <p><b>Type:</b> Remote |</p>
                    <p><b>Salary:</b> 35.000$ |</p>
                    <p><b>Tech:</b> Java, Springboot</p>
                </div>
            </div>

            <div class='flex-item-column'>
                <p class='text-underline'><b>Requirements</b></p>
                <div class='flex-list-row'>
                    <p><b>Experience:</b> +4 years |</p>
                    <p><b>Soft Skills:</b> Lorem, Ipsum, Dolor, Amet</p>
                    <p><b>Languages:</b> English, Spanish, Dutch </p>
                </div>
            </div>

            <div class='flex-item-column'>
                <p class='text-underline'><b>Company data</b></p>

                <div class='flex-list-row'>
                    <p><b>Founded:</b> 12/06/2025 |</p>
                    <p><b>Location:</b> Praga |</p>
                    <p><b>Employees:</b> 35 |</p>
                    <p><b>Sector:</b> Tourism</p>
                </div>
            </div>


            <div class='flex-item-column'>
                <p class='text-underline'><b>Descripction:</b></p>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Explicabo, recusandae. Tenetur consectetur quibusdam nemo cum praesentium maxime rerum, ea inventore, voluptates, nesciunt repellat dolorum ab? Commodi voluptas error nostrum asperiores?</p>

                <button class='bg-success mt-1'>Apply</button>
            </div>
        </div>
    </div>
</div>

<?php require_once './templates/footer.php';
