<?php
require_once './templates/header.php';
?>

<div class='current-content'>
    <h3 class='border-bottom'>Candidatures</h3>

    <form class='flex-list-column align-items-left' action='#' method='GET'>
        <div class='grid-form w-100'>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='position'>Positon</label>
                <select class='w-100' name='position'>
                    <option value='-'>-</option>
                    <option value='back-end-developer'>Back End Developer</option>
                    <option value='front-end-developer'>Front End Developer</option>
                    <option value='full-stack-developer'>Full Stack Developer</option>
                    <option value='cloud-enigeer'>Cloud Engineer</option>
                </select>
            </div>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='experience'>Experience</label>
                <select class='w-100' name='experience'>
                    <option value='-'>-</option>
                    <option value='no-experience'>No experience</option>
                    <option value='1-3'>1 - 3 years</option>
                    <option value='3-5'>3 - 5 years</option>
                    <option value='5'>5 > years</option>
                </select>
            </div>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='technologies'>Technologies</label>
                <select class='w-100' name='technologies'>
                    <option value='-'>-</option>
                    <option value='php'>PHP</option>
                    <option value='java'>Java</option>
                    <option value='javascript'>JavaScript</option>
                    <option value='python'>Python</option>
                    <option value='azure'>Azure</option>
                </select>
            </div>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='state'>State</label>
                <select class='w-100' name='state'>
                    <option value='-'>-</option>
                    <option value='hired'>Hired</option>
                    <option value='advancing'>Advancing</option>
                    <option value='processing'>Processing</option>
                    <option value='rejected'>Rejected</option>
                </select>
            </div>
        </div>

        <button class='bg-success mt-1'>Search</button>
    </form>

    <p class='text-left mt-1'><b>Results</b>: 6</p>

    <div class='flex-list-column' id='job-list'>
        <a href='job.php' class='flex-item flex-item-gradient border-none shadow'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-success'>
                    <p>Hired</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>

        <a href='job.php' class='flex-item flex-item-gradient-light border-none shadow'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-light-success'>
                    <p>Advancing</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>
        <a href='job.php' class='flex-item flex-item-gradient border-none shadow warning'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-warning'>
                    <p>Processing</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>
        <a href='job.php' class='flex-item flex-item-gradient border-none shadow warning'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-warning'>
                    <p>Processing</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>
        <a href='job.php' class='flex-item flex-item-gradient border-none shadow unactive'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-danger'>
                    <p>Rejected</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>
        <a href='job.php' class='flex-item flex-item-gradient border-none shadow unactive'>
            <div class='flex-item-header'>
                <h4>Full Stack Developer</h4>
                <div class='alert alert-danger'>
                    <p>Rejected</p>
                </div>
            </div>
            <div class='flex-item-description'>
                <p><b>Experience:</b> +4 years</p>
                <p><b>Type:</b> Remote</p>
                <p><b>Salary:</b> 35.000$</p>
                <p><b>Techs:</b> Java, Springboot</p>
            </div>
        </a>
    </div>
</div>

<?php require_once './templates/footer.php';
