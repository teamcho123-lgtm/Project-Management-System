<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="assets/css_style/main_project_detail.css">
    <title></title>
</head>
<style>
</style>

<body>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('editModal');
            const editBtn = document.getElementById('editbtn');
            const cancelBtn = document.getElementById('cancelBtn');

            if (editBtn && modal) {
                editBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    modal.classList.add('show');
                });
            }

            if (cancelBtn && modal) {
                cancelBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    modal.classList.remove('show');
                });
            }
        });
    </script>
</body>

</html>