<?php
require_once './templates/header.php';
?>


<div class='current-content'>
    <h3 class='border-bottom'>Edit Company Name</h3>
    <div class='banner-medium'></div>

    <form action='flex-list-column'>
        <div class='flex-list-row'>
            <div class='grid-form-5 w-100'>
                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Name</label>
                    <input class='w-100' type='text' placeholder='name'>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Founded</label>
                    <input class='w-100' type='date' placeholder=''>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Location</label>
                    <input class='w-100' type='text' placeholder='Location'>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Employees</label>
                    <input class='w-100' type='number' placeholder='0'>
                </div>

                <div class='flex-list-column align-items-start w-100'>
                    <label for=''>Sector</label>
                    <input class='w-100' type='text' placeholder='Sector'>
                </div>
            </div>
        </div>

        <div class='flex-list-column w-100'>
            <div class='flex-list-column align-items-start w-100'>
                <label for=''>Description</label>
                <textarea name='' id=''>Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempora, laudantium soluta laborum quos eius cum iusto! Esse nam autem accusamus fugit beatae ducimus est ab! Iusto ipsa nemo recusandae quasi.</textarea>
            </div>

            <div class='flex-list-column align-items-start w-100'>
                <label for=''>File</label>
                <input type='file' name='' id=''>
            </div>

        </div>

        <button class='bg-success mt-2'>Edit</button>
    </form>

</div>

<?php require_once './templates/footer.php';
