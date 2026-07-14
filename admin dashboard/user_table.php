<?php
// Include database connection and data fetching functions
include 'connect.php';
include 'data.php';

// Fetch users from the database
$users = getUsers($pdo);

?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main>
    <h1>Dashboard</h1>
    <div class="recent-orders">
        <h2>User Information</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Address</th>
                    <th>Change Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['ID']); ?></td>
                            <td><?php echo htmlspecialchars($user['Name']); ?></td>
                            <td><?php echo htmlspecialchars($user['Email']); ?></td>
                            <td><?php echo htmlspecialchars($user['Type']); ?></td>
                            <td><?php echo htmlspecialchars($user['Address']); ?></td>
                            <td>
                                <form class="role-form" data-userid="<?php echo $user['ID']; ?>">
                                    <select class="form-select role-select" name="type" style="width: 50px; text-align: center;border:solie 1px;">
                                        <option value="Admin" <?= $user['Type'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
                                        <option value="User" <?= $user['Type'] == 'User' ? 'selected' : '' ?>>User</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary update-btn" style="background:none; color:#7380ec ;">Update</button>
                                </form>
                            </td>
                            <td>

                                <a href="user_delete.php?uid=<?php echo $user['ID']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="#">Show All</a>
    </div>
</main>

<?php include 'right-section.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.role-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = this.getAttribute('data-userid');
            const type = this.querySelector('.role-select').value;
            const updateBtn = this.querySelector('.update-btn');
            
            updateBtn.disabled = true;
            updateBtn.textContent = 'Updating...';
            
            fetch('user_update_role.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `uid=${userId}&type=${type}`
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating role');
            })
            .finally(() => {
                updateBtn.disabled = false;
                updateBtn.textContent = 'Update';
            });
        });
    });
});
</script>

<script src="js/index.js"></script>