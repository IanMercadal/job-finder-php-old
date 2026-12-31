<?php
require_once './templates/header.php';
require_once './environment.php';

// REQUIREMENTS
require_once './models/Job.php';
require_once './controllers/job.controller.php';

require_once './models/Profession.php';
require_once './controllers/profession.controller.php';

require_once './models/Technology.php';
require_once './controllers/technology.controller.php';


// CHECK FILTERS
$profession_get = 0;
$experience_get = '';
$technology_get = 0;

if(isset($_GET) && !empty($_GET)) {
    if((isset($_GET['profession'])) && trim($_GET['profession']) != '') {
        $profession_get = $_GET['profession'];
    }
    if(isset($_GET['experience']) && trim($_GET['experience']) != '') {
        $experience_get = $_GET['experience'];
    }
    if(isset($_GET['technology']) && trim($_GET['technology']) != '') {
        $technology_get = $_GET['technology'];
    }
}

$jobs_controller = new JobController();
$jobs = $jobs_controller->getJobsList($profession_get, $experience_get, $technology_get);
$results = count($jobs);

// TODO: MOVE TO HEADER OR CREATE A JSON OR WHATEVER TO AVOID CALL IT ALL THE TIME
$profession_controller = new Profession();
$professions = $profession_controller->getProfessionList();

$technology_controller = new TechnologyController();
$technologies = $technology_controller->getTechnologiesList();

?>

<div class='current-content'>
    <h3 class='border-bottom'>Jobs</h3>

    <form class='flex-list-column align-items-left' action='#' method='GET'>
        <div class='grid-form-3 w-100'>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='profession'>Positon</label>
                <select class='w-100' name='profession'>
                    <option value='' selected></option>
                    <?php foreach ($professions as $profession) { ?>
                            <option value='<?php echo $profession['id'] ?>' <?php echo $profession['id'] == $profession_get ? 'selected' : '' ?>>
                                <?php echo $profession['name'] ?>
                            </option>
                    <?php } ?>
                </select>
            </div>
            <div class='flex-list-column align-items-left w-100 mt-0'>
                <label for='experience'>Experience</label>
                <select class='w-100' name='experience'>
                    <option value=''></option>
                    <option value='0' <?php echo $experience_get == '0' ? 'selected' : '' ?> >No experience</option>
                    <option value='1-3' <?php echo $experience_get == '1-3' ? 'selected' : '' ?> >1 - 3 years</option>
                    <option value='1-5' <?php echo $experience_get == '1-5' ? 'selected' : '' ?> >3 - 5 years</option>
                    <option value='5' <?php echo $experience_get == '5' ? 'selected' : '' ?> >5 > years</option>
                </select>
            </div>
            <div class='flex-list-column align-items-start w-100 mt-0'>
                <label for='technology'>Technology</label>
                <select class='w-100' name='technology'>
                    <option value=''></option>
                    <?php foreach ($technologies as $tech) { ?>
                        <option value='<?php echo $tech['id'] ?>' <?php echo $tech['id'] == $technology_get ? 'selected' : '' ?>>
                            <?php echo $tech['name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <button type='submit' class='bg-success mt-1'>Search</button>
    </form>

    <p class='text-left mt-1'><b>Results</b>: <?php echo $results ?></p>

    <div class='flex-list-column' id='job-list'>
        <?php
        if (!empty($jobs)) {
            foreach ($jobs as $job) {
                if ($job['job_state'] == 'active') {
        ?>
                    <a href='job.php' class='flex-item flex-item-gradient border-none shadow'>
                        <div class='flex-item-header'>
                            <h4><?php echo $job['job_title'] ?></h4>
                            <div class='alert alert-success'>
                                <p><?php echo $job['job_state'] ?></p>
                            </div>
                        </div>
                        <div class='flex-item-description'>
                            <p><b>Experience:</b> +<?php echo $job['job_experience'] ?> years</p>
                            <p><b>Type:</b> <?php echo $job['job_type'] ?></p>
                            <p><b>Salary:</b> <?php echo $job['job_salary'] ?>$</p>
                            <p><b>Techs:</b> <?php echo $job['job_techs'] ?></p>
                        </div>
                    </a>
                <?php
                } else {
                ?>
                    <a href='job.php' class='flex-item flex-item-gradient border-none shadow unactive'>
                        <div class='flex-item-header'>
                            <h4><?php echo $job['job_title'] ?></h4>
                            <div class='alert alert-danger'>
                                <p><?php echo $job['job_state'] ?></p>
                            </div>
                        </div>
                        <div class='flex-item-description'>
                            <p><b>Experience:</b> +<?php echo $job['job_experience'] ?> years</p>
                            <p><b>Type:</b> <?php echo $job['job_type'] ?></p>
                            <p><b>Salary:</b> <?php echo $job['job_salary'] ?>$</p>
                            <p><b>Techs:</b> <?php echo $job['job_techs'] ?></p>
                        </div>
                    </a>
            <?php
                }
            }
        } else {
            ?>
            <h3>Results not found</h3>
            <svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 647.63626 632.17383" xmlns:xlink="http://www.w3.org/1999/xlink" role="img" artist="Katerina Limpitsouni" source="https://undraw.co/">
                <path d="M687.3279,276.08691H512.81813a15.01828,15.01828,0,0,0-15,15v387.85l-2,.61005-42.81006,13.11a8.00676,8.00676,0,0,1-9.98974-5.31L315.678,271.39691a8.00313,8.00313,0,0,1,5.31006-9.99l65.97022-20.2,191.25-58.54,65.96972-20.2a7.98927,7.98927,0,0,1,9.99024,5.3l32.5498,106.32Z" transform="translate(-276.18187 -133.91309)" fill="#f2f2f2" />
                <path d="M725.408,274.08691l-39.23-128.14a16.99368,16.99368,0,0,0-21.23-11.28l-92.75,28.39L380.95827,221.60693l-92.75,28.4a17.0152,17.0152,0,0,0-11.28028,21.23l134.08008,437.93a17.02661,17.02661,0,0,0,16.26026,12.03,16.78926,16.78926,0,0,0,4.96972-.75l63.58008-19.46,2-.62v-2.09l-2,.61-64.16992,19.65a15.01489,15.01489,0,0,1-18.73-9.95l-134.06983-437.94a14.97935,14.97935,0,0,1,9.94971-18.73l92.75-28.4,191.24024-58.54,92.75-28.4a15.15551,15.15551,0,0,1,4.40966-.66,15.01461,15.01461,0,0,1,14.32032,10.61l39.0498,127.56.62012,2h2.08008Z" transform="translate(-276.18187 -133.91309)" fill="#3f3d56" />
                <path d="M398.86279,261.73389a9.0157,9.0157,0,0,1-8.61133-6.3667l-12.88037-42.07178a8.99884,8.99884,0,0,1,5.9712-11.24023l175.939-53.86377a9.00867,9.00867,0,0,1,11.24072,5.9707l12.88037,42.07227a9.01029,9.01029,0,0,1-5.9707,11.24072L401.49219,261.33887A8.976,8.976,0,0,1,398.86279,261.73389Z" transform="translate(-276.18187 -133.91309)" fill="#3C847C" />
                <circle cx="190.15351" cy="24.95465" r="20" fill="#3C847C" />
                <circle cx="190.15351" cy="24.95465" r="12.66462" fill="#fff" />
                <path d="M878.81836,716.08691h-338a8.50981,8.50981,0,0,1-8.5-8.5v-405a8.50951,8.50951,0,0,1,8.5-8.5h338a8.50982,8.50982,0,0,1,8.5,8.5v405A8.51013,8.51013,0,0,1,878.81836,716.08691Z" transform="translate(-276.18187 -133.91309)" fill="#e6e6e6" />
                <path d="M723.31813,274.08691h-210.5a17.02411,17.02411,0,0,0-17,17v407.8l2-.61v-407.19a15.01828,15.01828,0,0,1,15-15H723.93825Zm183.5,0h-394a17.02411,17.02411,0,0,0-17,17v458a17.0241,17.0241,0,0,0,17,17h394a17.0241,17.0241,0,0,0,17-17v-458A17.02411,17.02411,0,0,0,906.81813,274.08691Zm15,475a15.01828,15.01828,0,0,1-15,15h-394a15.01828,15.01828,0,0,1-15-15v-458a15.01828,15.01828,0,0,1,15-15h394a15.01828,15.01828,0,0,1,15,15Z" transform="translate(-276.18187 -133.91309)" fill="#3f3d56" />
                <path d="M801.81836,318.08691h-184a9.01015,9.01015,0,0,1-9-9v-44a9.01016,9.01016,0,0,1,9-9h184a9.01016,9.01016,0,0,1,9,9v44A9.01015,9.01015,0,0,1,801.81836,318.08691Z" transform="translate(-276.18187 -133.91309)" fill="#3C847C" />
                <circle cx="433.63626" cy="105.17383" r="20" fill="#3C847C" />
                <circle cx="433.63626" cy="105.17383" r="12.18187" fill="#fff" />
            </svg>
        <?php
        }
        ?>
    </div>

    <?php if (!empty($jobs)) { ?>
        <div class='pagination flex-list-row mt-1'>
            <div class='pagination-button active'>1</div>
            <div class='pagination-button border'>2</div>
            <div class='pagination-button border'>3</div>
            <div class='pagination-button border'>4</div>
        </div>
    <?php } ?>

</div>

<?php require_once './templates/footer.php';
