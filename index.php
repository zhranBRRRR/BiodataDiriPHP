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
    "JavaScript" => 81,
    "React" => 81,
    "Lua" => 72, 
    "PHP" => 21, 
    "Python" => 53, 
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

$pfp = "image.jpeg"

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
        .rightDiv {
            display: flex;
            justify-content: flex-end;
        }
        h1 { 
            color: #333;
        }
    </style>
</head>
<body>


    

    <header>
        <h1>welcome to my biography page!!</h1>
        <p>Hai :D Namaku <?php echo $nickname; ?>, orang <?php echo $citizenship; ?> <?php echo $gender; ?> saat ini tahun <?php echo $currentYear; ?>, aku berumur <?php echo $age; ?> tahun. 
        10 tahun lagi di tahun <?php echo $currentYear + 10 ?> di umur <?php echo $age + 10 ?> rencana yang akan aku capai adalah menjadi <?php echo $tenyearhope; ?>.</p>

        <img height="100" src="<?php echo $pfp; ?>">

        <div class="rightDiv">
            <a href="schedule.php">Liat jadwal kelas dan piket ➡</a>
        </div>
    </header>

    <div class="card">
        <h2>Hobbies</h2>
        <ol>
            <?php foreach ($hobby as $h): ?>
                <li><?php echo htmlspecialchars($h); ?></li>
            <?php endforeach; ?>
        </ol>
    </div>

    
    <div class="card">
        <h2>Skills</h2>
        <ul>
            <?php foreach ($skills as $skill => $level): ?>
            <li>
                <?php echo htmlspecialchars($skill); ?>: 
                <input type="range" min="0" max="100" value="<?php echo $level; ?>" disabled>
                <?php echo $level; ?>%
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
        
    <div class="card">
        <h2>Makanan favorit</h2>
        <ul style="list-style-type:square;">
            <?php foreach ($favoritefoods as $food): ?>
                <li><?php echo htmlspecialchars($food); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="card">
        <h2>Minuman favorit</h2>
        <ol type="A">
            <?php foreach ($favoritedrinks as $drink): ?>
                <li><?php echo htmlspecialchars($drink); ?></li>
            <?php endforeach; ?>
        </ol>
    </div>

    <div class="card">
        <h2>Riwayat pendidikan</h2>
        <table style="width:100%; border-collapse: collapse;" border="1">
            <tr>
                <th>Tingkat</th>
                <th>Nama Sekolah</th>
                <th>Tahun Mulai</th>
                <th>Tahun Lulus</th>
            </tr>
            <?php foreach ($pasteducation as $edu): ?>
            <tr>
                <td><?php echo htmlspecialchars($edu['level']); ?></td>
                <td><?php echo htmlspecialchars($edu['name']); ?></td>
                <td><?php echo htmlspecialchars($edu['startyear']); ?></td>
                <td><?php echo htmlspecialchars($edu['endyear']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>



    </div>
    
    </div>
    <footer>
        <?php echo $email; ?> | <?php echo $phonenumber; ?><br>
        <marquee><?php echo htmlspecialchars($lifemotto); ?></marquee>
    </footer>

</body>
</html>