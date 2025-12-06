<!DOCTYPE html>
<html>
<head>
    <title>Register Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-div">
    <h2>Register Player</h2>

    <form action="savePlayer.php" method="post">
        <label>Full Name:</label>
        <input type="text" name="fullName" required>

        <label>Nationality:</label>
        <input type="text" name="nationality" required>

        <label>Position:</label>
        <input type="text" name="position" required>

        <label>Agent ID (optional):</label>
        <input type="number" name="agentID">

        <input type="submit" value="Save Player">
    </form>
</div>

</body>
</html>
