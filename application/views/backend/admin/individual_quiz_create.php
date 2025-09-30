<!DOCTYPE html>
<html>

<head>
    <title>Create Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
            padding: 25px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h4 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            margin-bottom: 16px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }
 
        input [type="submit"]
    
        input[type="submit"],
        .back-button button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"] {
            background-color: #313A46;
            color: white;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #1e242c;
        }

        .back-button {
            margin: 20px 0 0 30px;
        }

        .back-button button {
            background-color: #727CF5;
            color: white;
        }


        .back-button button:hover {
            background-color: #5a63d8;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="back-button">
        <a href="<?= site_url('admin/individual_quiz_index') ?>">
            <button><i class="fa fa-arrow-left"></i> Back</button>
        </a>
    </div>

    <div class="container">
        <h4>Create Quiz</h4>
        <form action="<?= site_url('admin/individual_quiz_create') ?>" method="post">
            <label for="title">Title <span style="color: red;">*</span></label>
          <input type="text" name="title"
    value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>"
    pattern="[A-Za-z0-9 ]+" title="Only letters, numbers, and spaces are allowed." required>

        _<label for="timer">Timer (in minutes) <span style="color: red;">*</span></label>
<input type="text" name="timer"
    value="<?= isset($_POST['timer']) ? htmlspecialchars($_POST['timer']) : '' ?>"
    pattern="^[1-9][0-9]*$"
    title="Enter a valid number greater than 0 (no leading zeros, no special characters)" 
    required>
            <label for="description">Description</label>
            <textarea name="description" rows="4"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '' ?></textarea>

            <input type="submit" value="Create Quiz">
        </form>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.get('error') === 'exists') {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'A Quiz with this title already exists. Please use a different title.',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                const newUrl = window.location.origin + window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            });
        }

        if (urlParams.get('success') === '1') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Quiz created successfully!',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = "<?= site_url('admin/individual_quiz_index') ?>";
            });
        }
    </script>
</body>

</html>