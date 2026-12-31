<?php
require_once './templates/header.php';
?>


<div class='current-content'>
    <h3 class='border-bottom'>Create Job</h3>

    <form action='flex-list-column'>
        <div class='flex-list-column align-items-start w-100'>
            <h3>Job Info</h3>

            <div class='grid-form-5 w-100'>
                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Name</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>-</option>
                        <option value=''>Back End Developer</option>
                        <option value=''>Front End Developer</option>
                        <option value=''>Full Stack Developer</option>
                        <option value=''>Cloud Engineer</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Type</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>Presential</option>
                        <option value=''>Hybrid</option>
                        <option value=''>Remote</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Salary</label>
                    <input class='w-100' type='number' placeholder='35000'>
                </div>


                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Tech 1</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>-</option>
                        <option value=''>PHP</option>
                        <option value=''>Java</option>
                        <option value=''>JavaScript</option>
                        <option value=''>Python</option>
                        <option value=''>Azure</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Tech 2</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>-</option>
                        <option value=''>Laravel</option>
                        <option value=''>Springboot</option>
                        <option value=''>Vue 3</option>
                        <option value=''>Flask</option>
                    </select>
                </div>
            </div>
        </div>

        <div class='flex-list-column align-items-start w-100'>
            <h3>Requirement</h3>

            <div class='grid-form-5 w-100'>
                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Experience</label>
                    <input class='w-100' type='number' placeholder='2'>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>First Soft Skill</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>-</option>
                        <option value=''>Back End Developer</option>
                        <option value=''>Front End Developer</option>
                        <option value=''>Full Stack Developer</option>
                        <option value=''>Cloud Engineer</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Second Soft Skill</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>-</option>
                        <option value=''>Back End Developer</option>
                        <option value=''>Front End Developer</option>
                        <option value=''>Full Stack Developer</option>
                        <option value=''>Cloud Engineer</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>First Language</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>English</option>
                        <option value=''>Spanish</option>
                        <option value=''>German</option>
                        <option value=''>Dutch</option>
                    </select>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Second Language</label>
                    <select class='w-100' name='' id=''>
                        <option value=''>English</option>
                        <option value=''>Spanish</option>
                        <option value=''>German</option>
                        <option value=''>Dutch</option>
                    </select>
                </div>
            </div>
        </div>

        <div class='flex-list-column w-100'>
            <div class='flex-list-column align-items-start w-100'>
                <label for=''>Description</label>
                <textarea name='' id=''>Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.</textarea>
            </div>
        </div>

        <button class='bg-success mt-2 mb-1'>Create</button>
    </form>

</div>

<?php require_once './templates/footer.php';
