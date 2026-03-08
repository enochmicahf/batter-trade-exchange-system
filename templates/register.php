<?php include 'header.php'; ?>

<h1>Register</h1>
<form action="/register" method="post">
    <label for="full_name">Full Name:</label>
    <input type="text" id="full_name" name="full_name" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <label for="role">Role:</label>
    <select id="role" name="role" required>
        <option value="student">Student</option>
        <option value="staff">Staff</option>
        <option value="admin">Administrator</option>
    </select>

    <button type="submit">Register</button>
</form>

<?php include 'footer.php'; ?>