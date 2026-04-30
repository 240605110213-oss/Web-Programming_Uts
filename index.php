<!DOCTYPE html>
<html>
<head>
    <title>CMS Blog</title>
</head>
<body>

<h2>Data Penulis</h2>

<button onclick="bukaForm()">+ Tambah Penulis</button>

<div id="formArea" style="display:none; margin-top:20px;">
    <form id="formPenulis" enctype="multipart/form-data">
        <input type="text" name="nama_depan" placeholder="Nama Depan" required><br><br>
        <input type="text" name="nama_belakang" placeholder="Nama Belakang" required><br><br>
        <input type="text" name="user_name" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="file" name="foto"><br><br>

        <button type="submit">Simpan</button>
    </form>
</div>

<hr>

<div id="data"></div>

<script>
function bukaForm() {
    document.getElementById('formArea').style.display = 'block';
}

function loadData() {
    fetch('ambil_penulis.php')
    .then(res => res.text())
    .then(data => {
        document.getElementById('data').innerHTML = data;
    });
}

document.getElementById('formPenulis').onsubmit = function(e) {
    e.preventDefault();

    fetch('simpan_penulis.php', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);

        if(res.status === 'success'){
            this.reset();
            document.getElementById('formArea').style.display = 'none';
            loadData();
        }
    });
}

loadData();
</script>

</body>
</html>