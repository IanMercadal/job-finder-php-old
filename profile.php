<?php

// REQUIREMENTS
require_once './templates/header.php';

// GET USER PROFILE
$profile = array(
    'name' => 'Ian',
    'surname' => 'Mercadal',
    'email' => 'email@email.es',
    'profession_id' => '2',
    'state' => '0',
    'want_to' => 'Find a job',
    'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.'
);

$experiences = array(
    0 => array(
        'company_name' => 'First Company',
        'date_start' => '01-01-2022',
        'date_end' => '31-12-2022',
        'profesion' => 'Full Stack Developer',
        'description' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Totam maxime, similique deserunt repellat odio doloremque sed consectetur accusantium quibusdam ducimus reiciendis blanditiis molestias eum excepturi repellendus illum vel in. Totam!
                            Aliquid quo maxime nobis eaque rem mollitia ut, sequi velit alias, eius qui voluptatibus, molestias veritatis. Eligendi beatae enim rerum obcaecati totam, nam aliquam ea, provident natus unde dolorem dolor?',
    ),
    1 => array(
        'company_name' => 'Second Company',
        'date_start' => '01-01-2023',
        'date_end' => '31-12-2023',
        'profesion' => 'Back End Developer',
        'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.',
    ),
    2 => array(
        'company_name' => 'Third Company',
        'date_start' => '01-01-2024',
        'date_end' => '31-12-2024',
        'profesion' => 'Front End Developer',
        'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.',
    ),
    3 => array(
        'company_name' => 'Third Company',
        'date_start' => '01-01-2025',
        'date_end' => '31-12-2025',
        'profesion' => 'Back End Developer',
        'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.',
    ),
    4 => array(
        'company_name' => 'Third Company',
        'date_start' => '01-01-2025',
        'date_end' => '31-12-2025',
        'profesion' => 'Back End Developer',
        'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.',
    )
);

?>

<div class='content'>
    <div class='current-content'>
        <h3 class='border-bottom'>Profile</h3>

        <div class='profile'>
            <div class='profile-data'>
                <form class='flex-list-column p-2 mt-0' action="#" method="POST">

                    <img class='profile-image' src='./images/profile.png' alt=''>

                    <div class='flex-list-column align-items-start w-100'>
                        <label for='name'>Name</label>
                        <input class='w-100' type='text' value='<?php echo $profile['name'] ?>' placeholder='name'>
                    </div>
                    <div class='flex-list-column align-items-start w-100'>
                        <label for='surname'>Surname</label>
                        <input class='w-100' type='text' value='<?php echo $profile['surname'] ?>' placeholder='surname'>
                    </div>
                    <div class='flex-list-column align-items-start w-100'>
                        <label for='email'>Email</label>
                        <input class='w-100' type='email' value='<?php echo $profile['email'] ?>' placeholder='email@email.es'>
                    </div>

                    <div class='flex-list-column align-items-start w-100'>
                        <label for='profession'>Profession</label>
                        <select class='w-100' name='profession' id=''>
                            <option value='1' <?php echo $profile['profession_id'] == 1 ? 'selected' : '' ?> >Full Stack Developer</option>
                            <option value='2' <?php echo $profile['profession_id'] == 2 ? 'selected' : '' ?> >Back End Developer</option>
                            <option value='3' <?php echo $profile['profession_id'] == 3 ? 'selected' : '' ?> >Front End Developer</option>
                        </select>
                    </div>

                    <div class='flex-list-column align-items-start w-100'>
                        <label for='state'>State</label>
                        <select class='w-100' name='state'>
                            <option value='0' <?php echo $profile['state'] == 0 ? 'selected' : '' ?> >Unemployed</option>
                            <option value='1' <?php echo $profile['state'] == 1 ? 'selected' : '' ?> >Working</option>
                        </select>
                    </div>

                    <div class='flex-list-column align-items-start w-100'>
                        <label for='want_to'>Want to</label>
                        <select class='w-100' name='want_to'>
                            <option value='0' <?php echo $profile['want_to'] == 0 ? 'selected' : '' ?> >Find a job</option>
                            <option value='1' <?php echo $profile['want_to'] == 1 ? 'selected' : '' ?> >Just Looking</option>
                        </select>
                    </div>

                    <div class='flex-list-column align-items-left w-100'>
                        <button class="bg-success">Save</button>
                    </div>
                </form>
            </div>

            <div class='profile-experience'>
                <!-- PROFILE DESCRIPTION -->
                <div class="profile-experience-description">                
                    <h3 class='mt-1 border-bottom'>Experience</h3>

                    <form class='flex-list-row w-100' action="#" method="POST">
                        <div class='flex-list-column align-items-start w-100'>
                            <label for='description'>Description</label>
                            <textarea class="textarea-medium" name='description' id=''><?php echo $profile['description'] ?></textarea>
                            <button class="bg-success">Save</button>
                        </div>
                    </form>
                </div>

                <!-- JOB EXPERIENCES -->
                <div class="profile-experience-jobs">
                    <div class="flex-list-row align-items-center justify-content-between border-bottom w-100">
                        <h3 class=''>Jobs</h3>
                        <button class="small-button" onclick="displayNewExperienceOverlay()">+</button>
                    </div>
    
                    <!-- TODO: MUCH BETTER IF I DO A SWIPPER WITH BUTTONS, FOR NOW COVERS THE NEEDS -->
                    <div class='profile-experiences'>
                    <?php if(!empty($experiences)) { 
                        foreach ($experiences as $experience) {
                            ?>
                            <div class='flex-list-column align-items-left border-bottom gap-0'>
                                <div class='flex-list-row align-items-center'>
                                    <h4><?php echo $experience['profesion'] ?> |</h4>
                                    <p class='text-14-px m-0'><?php echo $experience['company_name'] ?> |</p>
                                    <p class='text-14-px m-0'><?php echo $experience['date_start'] ?> / <?php echo $experience['date_end'] ?></p>
                                </div>
                                <p><?php echo $experience['description'] ?></p>
                            </div>
                            <?php
                        } ?>
                    </div>
                    <?php } else { ?>
                        <p>No experiences added</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once './templates/footer.php';
