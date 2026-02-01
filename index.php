<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Details Page</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-in">
            <form action='phonepe/index.php' method="POST">
                <h1>Enter your details:</h1>
                <input type="text" name="name" placeholder="Name" required>
                <input type="text" name="phone" placeholder="Phone number" required>
               <input type="text" name="address" placeholder="Address" required>
                <input type="number" name="amount" placeholder="Amount to be paid" required>
                <button type="submit" name="submit">Submit</button>

                <!--<button  onclick="ajaxRegistration()">Register Now </button>-->
            </form>
           
        </div>

    </div>


    <script src="script.js"></script>
</body>

</html>