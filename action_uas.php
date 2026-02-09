<?php
$pengirim = $_POST['pengirim'];
$kata = $_POST['kata'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ucapan</title>
</head>

<body>
    <h1>Halooooooo... Ignatius Farrel Aditya Pratama 225314037 Temanku</h1>

    <h2>Selamat Natal 2025 dan Tahun Baru 2026</h2>

    <p><b>dari <?php echo $pengirim; ?></b></p>

    <p><?php echo $kata; ?></p>

    <p>Mari kita meriahkan dengan menyalakan/mematikan lampu</p>

    <!-- Lampu -->
    <img id="lampu" src="lamp_off.gif" width="120">

    <br><br>

    <button onclick="nyalakan()">Tekan untuk Menyalakan</button>
    <button onclick="matikan()">Tekan untuk Mematikan</button>

    <script>
        function nyalakan() {
            document.getElementById("lampu").src = "lamp_on.gif";
        }

        function matikan() {
            document.getElementById("lampu").src = "lamp_off.gif";
        }
    </script>

</body>
</html>
