<?php
$fullname = "Zahran Naufal Ramadhana";
$nickname = "Zahran";
$gender = "Laki-laki";

$religion = "Islam";

$birthloc = "Biak, Papua";
$birthdate = date("2009-09-18");
$age = date_diff(date_create($birthdate), date_create('today'))->y;

$address = "Jl. KRI Dewaruci I No. 10";
$tenyearhope = "Software developer / UX Engineer";
$hobby = ["koding", "design", "main game"];

$skills = [
    "JavaScript",
    "React",
    "Lua", 
    "PHP", 
    "Python", 
];

$pasteducation = [
    [
        "level" => "SD",
        "name" => "SD Inpres 1 Biak",
        "startyear" => "2015",
        "endyear" => "2021"
    ],
    [
        "level" => "SMP",
        "name" => "SMP Negeri 1 Semarang",
        "startyear" => "2021",
        "endyear" => "2024"
    ]
];
$citizenship = "Indonesia";

$phonenumber = "081240383133";
$email = "zhrannr13@gmail.com";

$favoritefoods = ["Nasi Goreng", "Sate Ayam", "Bakso"];
$favoritedrinks = ["Es Teh Manis", "Jus Alpukat", "Air Putih"];

$lifemotto = "even while results dont seem much, keep doing ur best";

$currentYear = date("Y");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <style>
    body {
        font-family: sans-serif;
        line-height: 1.6;
        padding: 20px;
        max-width: 800px;
        margin: auto;
    }

    .card {
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 8px;
        background: #f9f9f9;
        margin-bottom: 20px;
    }

    h1 {
        color: #333;
    }
    </style>
</head>

<body>

    <header>
        <h1>welcome to my jadwal!!</h1>
        <p>Hai :D Namaku <?php echo $nickname; ?>, orang <?php echo $citizenship; ?> <?php echo $gender; ?> saat ini tahun <?php echo $currentYear; ?>, aku berumur <?php echo $age; ?> tahun. 
            10 tahun lagi di tahun <?php echo $currentYear + 10 ?> di umur <?php echo $age + 10 ?> rencana yang akan aku
            capai adalah menjadi <?php echo $tenyearhope; ?>.</p>

        <a href="/">⬅ Kembali</a>

    </header>

    <div class="card">
        <h2>Jadwal kelas</h2>

        <table style="width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center;" border="1">
            <tr>
                <th>Hari</th>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                <th><?php echo $i; ?></th>
                <?php endfor; ?>
            </tr>

            <tr style="height: 50px;">
                <td>Senin</td>
                <td colspan="3">POR</td>
                <td colspan="2">BNG</td>
                <td colspan="2">BJW</td>
                <td colspan="3">PABP</td>
            </tr>
            <tr style="height: 50px;">
                <td>Selasa</td>
                <td colspan="2">INF</td>
                <td colspan="2">KKA</td>
                <td colspan="4">PGD</td>
                <td colspan="2">IPAS</td>
            </tr>
            <tr style="height: 50px;">
                <td>Rabu</td>
                <td colspan="2">PPS</td>
                <td colspan="2">BNG</td>
                <td colspan="2">BIN</td>
                <td colspan="2">MTK</td>
                <td colspan="2">SNM</td>
            </tr>
            <tr style="height: 50px;">
                <td>Kamis</td>
                <td colspan="4">PGD</td>
                <td colspan="4">GIM</td>
                <td colspan="2">IPAS</td>
            </tr>
            <tr style="height: 50px;">
                <td>Jum'at</td>
                <td colspan="2">BIN</td>
                <td colspan="2">SJR</td>
                <td colspan="2">MTK</td>
                <td colspan="2">IPAS</td>
            </tr>
        </table>

    </div>

    <div class="card">
        <h2>Jadwal piket</h2>

        <table style="width: 100%; border-collapse: collapse; table-layout: fixed; text-align: center;" border="1">

            <tr>
                <th>Senin</th>
                <th>Selasa</th>
                <th>Rabu</th>
                <th>Kamis</th>
                <th>Jum'at</th>
            </tr>

            <tr>
                <td>Ahmad</td>
                <td>Anandira</td>
                <td>Anggita</td>
                <td>Aurelia</td>
                <td style="background-color: blue;color: white;">Zahran</td>
            </tr>

            <tr>
                <td>Chayu</td>
                <td>Chessa</td>
                <td>Dimas</td>
                <td>Darius</td>
                <td>Azzahro</td>
            </tr>

            <tr>
                <td>Ulhaq</td>
                <td>Finza</td>
                <td>Furan</td>
                <td>Galuh</td>
                <td>Nnyko</td>
            </tr>

            <tr>
                <td>Kynan</td>
                <td>Tegar</td>
                <td>Maharani</td>
                <td>Aini</td>
                <td>Destia</td>
            </tr>

            <tr>
                <td>Zaidan</td>
                <td>Rania</td>
                <td>Silvia</td>
                <td>Aisyah</td>
                <td>Keisha</td>
            </tr>

            <tr>
                <td>Alif</td>
                <td>Vanessa</td>
                <td>Tiara</td>
                <td>M. Zidan</td>
                <td>Archuleta</td>
            </tr>

            <tr>
                <td>Vania</td>
                <td>Erel</td>
                <td>Athala</td>
                <td>Dzaky</td>
                <td>Khayra</td>
            </tr>

            <tr>
                <td>Dova</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>

        </table>

    </div>




    </div>
    <footer>
        <?php echo $email; ?> | <?php echo $phonenumber; ?><br>
        <marquee><?php echo htmlspecialchars($lifemotto); ?></marquee>
    </footer>

</body>

</html>