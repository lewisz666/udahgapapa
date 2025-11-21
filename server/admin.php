<?php
include __DIR__ . "/connect.php";
$result = mysqli_query($conn, "SELECT * FROM orders");
if (isset($_POST['update_status'])) {
  $id = $_POST['order_id'];
  $status = $_POST['new_status'];

  $update = "UPDATE orders SET status='$status' WHERE id=$id";
  mysqli_query($conn, $update);
}

$query = "SELECT * FROM orders ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - TopUpZone</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #0f172a;
      color: #f8fafc;
      margin: 0;
    }

    header {
      background-color: #1e293b;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }

    header h1 {
      color: #38bdf8;
      font-size: 1.5em;
    }

    button.logout {
      background-color: #ef4444;
      color: white;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }

    button.logout:hover {
      background-color: #dc2626;
    }

    main {
      padding: 30px 40px;
    }

    h2 {
      color: #38bdf8;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #1e293b;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
    }

    th {
      background-color: #334155;
      color: #e2e8f0;
    }

    tr:nth-child(even) {
      background-color: #273549;
    }

    .status {
      font-weight: bold;
      border-radius: 6px;
      padding: 5px 10px;
    }

    .pending {
      color: #facc15;
      background-color: rgba(250, 204, 21, 0.1);
    }

    .success {
      color: #22c55e;
      background-color: rgba(34, 197, 94, 0.1);
    }

    .failed {
      color: #ef4444;
      background-color: rgba(239, 68, 68, 0.1);
    }

    .actions button {
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-success {
      background-color: #22c55e;
      color: #0f172a;
    }

    .btn-failed {
      background-color: #ef4444;
      color: #fff;
    }

    .actions button:hover {
      opacity: 0.85;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      color: #94a3b8;
      padding: 20px;
      margin-top: 50px;
    }
  </style>
</head>
<body>
  <header>
    <h1>Dashboard Admin</h1>
    <button class="logout" onclick="logout()">Logout</button>
  </header>

  <main>
    <h2>Daftar Pesanan</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Game</th>
          <th>Player ID</th>
          <th>Nominal</th>
          <th>Harga</th>
          <th>Metode</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['game_id']) ?></td>
            <td><?= htmlspecialchars($row['player_id']) ?></td>
            <td><?= htmlspecialchars($row['nominal']) ?></td>
            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($row['payment_method']) ?></td>
            <td><span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
            <td class="actions">
              <form method="POST" style="display:inline;">
                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="new_status" value="success">
                <button type="submit" name="update_status" class="btn-success">Berhasil</button>
              </form>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="new_status" value="failed">
                <button type="submit" name="update_status" class="btn-failed">Gagal</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </main>

  <footer>
    &copy; 2025 TopUpZone Admin Dashboard
  </footer>

  <script>
    function logout() {
      alert("Kamu telah logout!");
      window.location.href = "index.html";
    }
  </script>
</body>
</html>
