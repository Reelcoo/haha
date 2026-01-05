<!doctype html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
    <style> .error{ color: #ff8080; text-align:center; margin-bottom:10px; } </style>
</head>
<body>
<div class="wrap">
    <div style="width: 400px; margin: 100px auto; padding: 20px; background: #0f172a; border-radius: 10px; color:white;">
        <h2 style="text-align:center;">Register</h2>

        <?php echo validation_errors('<div class="error">','</div>'); ?>
        <?php if($this->session->flashdata('pesan')): ?>
            <div style="color: #8ef08e; text-align: center; margin-bottom: 10px;"><?= $this->session->flashdata('pesan'); ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('index.php/register/process'); ?>">

            <label>Role</label><br>
            <select name="role" id="role-select" style="width:98%; padding:10px; margin-bottom:15px; border-radius:5px; border:none;">
                <option value="user" <?= set_select('role','user', TRUE); ?>>User</option>
                <option value="admin" <?= set_select('role','admin'); ?>>Admin</option>
            </select>

            <label>Username</label><br>
            <input type="text" name="username" value="<?= set_value('username'); ?>" required style="width:94%; padding:10px; margin-bottom:15px; border-radius:5px; border:none;"><br>

            <div id="token-wrap" style="display:none;">
                <label>Admin Token</label><br>
                <input type="text" name="admintoken" id="admintoken" placeholder="Masukkan token admin" style="width:94%; padding:10px; margin-bottom:15px; border-radius:5px; border:none;"><br>
            </div>

            <label>Password</label><br>
            <input type="password" name="password" required style="width:94%; padding:10px; margin-bottom:15px; border-radius:5px; border:none;"><br>

            <label>Confirm Password</label><br>
            <input type="password" name="passconf" required style="width:94%; padding:10px; margin-bottom:15px; border-radius:5px; border:none;"><br>

            <button type="submit" class="btn btn-add" style="width:100%; cursor:pointer;">Register</button>

            <p style="text-align:center; margin-top:15px;">
                <a href="<?= base_url('index.php/login'); ?>" style="color:#aaa; text-decoration:none;">&larr; Back to Login</a>
            </p>
        </form>

        <script>
            (function(){
                var select = document.getElementById('role-select');
                var wrap = document.getElementById('token-wrap');
                function toggle(){
                    if(select.value === 'admin') wrap.style.display = 'block'; else wrap.style.display = 'none';
                }
                select.addEventListener('change', toggle);
                // inisialisasi berdasarkan nilai server-side
                toggle();
            })();
        </script>
    </div>
</div>
</body>
</html>
