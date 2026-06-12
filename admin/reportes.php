<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generar Reporte</title>
    <style>
        
        body {
            margin: 0 auto; font-family: sans-serif, Arial, serif;
            padding: 40px;
        }
        .logo{
            color: #dba765; 
            font-family: serif; 
            font-weight: normal; 
            font-size: 25px;
            padding: 40px;
        }
        h1{font-size: 25px; padding: 0px 80px; font-family: serif; font-size: 30px; font-weight: normal;}
        form {
            display: flex;
            flex-direction: column;
            max-width: 300px;
        }
        label {
            margin-top: 10px;
        }
        select, button {
            padding: 8px;
            margin-top: 5px;
        }
        button {
            background-color: #dba765;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #000;
        }
        #exitbtn{background-color:  #908e8b; width: 300px;}
        #exitbtn:hover{background-color: black;}
        .form-reportes{margin: auto; margin-top: 50px;}
    </style>
</head>
<body>
    <div class="logo">SERENETY BAY</div>
    <h1>Generar Reporte de Reservaciones</h1>

    <form action="download_report.php" method="get" class="form-reportes">
        <label for="year">Selecciona el año:</label>
        <select name="year" id="year" required>
            <?php
            $currentYear = date('Y');
            for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                echo "<option value=\"$i\">$i</option>";
            }
            ?>
        </select>

        <label for="month">Selecciona el mes:</label>
        <select name="month" id="month" required>
            <?php
            for ($m = 1; $m <= 12; $m++) {
                $monthName = date('F', mktime(0, 0, 0, $m, 10));
                echo "<option value=\"$m\">$monthName</option>";
            }
            ?>
        </select>

        <button type="submit">Descargar Reporte</button>
        <a href="/hotel_reservaciones/index.php"><button type="button" id="exitbtn">Exit</button></a>
    </form>

</body>
</html>