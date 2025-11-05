<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD Example</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-semibold mb-4">User List</h2>
        <a href="add.php" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-4 inline-block">Add New User</a>
        
        <div class="overflow-x-auto bg-white rounded-lg shadow-md">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">ID</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Phone</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM users");
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr class="border-t">
                        <td class="px-4 py-2 text-sm text-gray-800"><?= $row['id']; ?></td>
                        <td class="px-4 py-2 text-sm text-gray-800"><?= $row['name']; ?></td>
                        <td class="px-4 py-2 text-sm text-gray-800"><?= $row['email']; ?></td>
                        <td class="px-4 py-2 text-sm text-gray-800"><?= $row['phone']; ?></td>
                        <td class="px-4 py-2 text-sm text-gray-800">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="text-blue-500 hover:text-blue-700">Edit</a> |
                            <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this record?');" class="text-red-500 hover:text-red-700">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
