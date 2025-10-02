<?php
session_start();

// Verificación de sesión
if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
    }
}else{
    header("location: ../login.php");
}

// Importar base de datos
include("../connection.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>Panel de Administrador</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom  0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Menú lateral -->
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td style="padding:0;margin:0;">
                                <p class="profile-title">Administrador</p>
                                <p class="profile-subtitle">admin@edoc.com</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <a href="../logout.php">
                                    <input type="button" value="Cerrar sesión" class="logout-btn btn-primary-soft btn">
                                </a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-dashbord menu-active menu-icon-dashbord-active">
                    <a href="index.php" class="non-style-link-menu non-style-link-menu-active">
                        <div><p class="menu-text">Panel</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-doctor">
                    <a href="doctors.php" class="non-style-link-menu">
                        <div><p class="menu-text">Doctores</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-schedule">
                    <a href="schedule.php" class="non-style-link-menu">
                        <div><p class="menu-text">Sesiones</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="appointment.php" class="non-style-link-menu">
                        <div><p class="menu-text">Citas</p></div>
                    </a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-patient">
                    <a href="patient.php" class="non-style-link-menu">
                        <div><p class="menu-text">Pacientes</p></div>
                    </a>
                </td>
            </tr>
        </table>
    </div>

    <!-- Cuerpo del dashboard -->
    <div class="dash-body" style="margin-top: 15px">
        <table border="0" width="100%" style="border-spacing:0; margin:0; padding:0;">
            <tr>
                <!-- Barra de búsqueda -->
                <td colspan="2" class="nav-bar">
                    <form action="doctors.php" method="post" class="header-search">
                        <input type="search" name="search" class="input-text header-searchbar" placeholder="Buscar doctor por nombre o correo" list="doctors">&nbsp;&nbsp;

                        <?php
                        echo '<datalist id="doctors">';
                        $list11 = $database->query("SELECT docname, docemail FROM doctor;");
                        while($row00 = $list11->fetch_assoc()){
                            $d = $row00["docname"];
                            $c = $row00["docemail"];
                            echo "<option value='$d'>";
                            echo "<option value='$c'>";
                        }
                        echo '</datalist>';
                        ?>

                        <input type="submit" value="Buscar" class="login-btn btn-primary-soft btn" style="padding:10px 25px;">
                    </form>
                </td>

                <!-- Fecha y estadísticas -->
                <td width="15%">
                    <p style="font-size:14px; color:rgb(119,119,119); text-align:right; margin:0; padding:0;">
                        Fecha de hoy
                    </p>
                    <p class="heading-sub12" style="padding:0; margin:0;">
                        <?php 
                        date_default_timezone_set('Asia/Kolkata');
                        $today = date('Y-m-d');
                        echo $today;

                        // Consultas estadísticas
                        $patientrow = $database->query("SELECT * FROM patient;");
                        $doctorrow = $database->query("SELECT * FROM doctor;");
                        $appointmentrow = $database->query("SELECT * FROM appointment WHERE appodate >= '$today';");
                        $schedulerow = $database->query("SELECT * FROM schedule WHERE scheduledate = '$today';");
                        ?>
                    </p>
                </td>

                <td width="10%">
                    <button class="btn-label" style="display:flex; justify-content:center; align-items:center;">
                        <img src="../img/calendar.svg" width="100%">
                    </button>
                </td>
            </tr>

            <!-- Estadísticas rápidas -->
            <tr>
                <td colspan="4">
                    <center>
                        <table class="filter-container" style="border:none;" border="0">
                            <tr>
                                <td colspan="4">
                                    <p style="font-size:20px; font-weight:600; padding-left:12px;">Estado</p>
                                </td>
                            </tr>
                            <tr>
                                <!-- Doctores -->
                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px; margin:auto; width:95%; display:flex;">
                                        <div>
                                            <div class="h1-dashboard"><?php echo $doctorrow->num_rows; ?></div><br>
                                            <div class="h3-dashboard">Doctores</div>
                                        </div>
                                        <div class="btn-icon-back dashboard-icons" style="background-image:url('../img/icons/doctors-hover.svg');"></div>
                                    </div>
                                </td>

                                <!-- Pacientes -->
                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px; margin:auto; width:95%; display:flex;">
                                        <div>
                                            <div class="h1-dashboard"><?php echo $patientrow->num_rows; ?></div><br>
                                            <div class="h3-dashboard">Pacientes</div>
                                        </div>
                                        <div class="btn-icon-back dashboard-icons" style="background-image:url('../img/icons/patients-hover.svg');"></div>
                                    </div>
                                </td>

                                <!-- Nuevas citas -->
                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px; margin:auto; width:95%; display:flex;">
                                        <div>
                                            <div class="h1-dashboard"><?php echo $appointmentrow->num_rows; ?></div><br>
                                            <div class="h3-dashboard">Nuevas citas</div>
                                        </div>
                                        <div class="btn-icon-back dashboard-icons" style="background-image:url('../img/icons/book-hover.svg');"></div>
                                    </div>
                                </td>

                                <!-- Sesiones de hoy -->
                                <td style="width:25%;">
                                    <div class="dashboard-items" style="padding:20px; margin:auto; width:95%; display:flex; padding-top:26px; padding-bottom:26px;">
                                        <div>
                                            <div class="h1-dashboard"><?php echo $schedulerow->num_rows; ?></div><br>
                                            <div class="h3-dashboard" style="font-size:15px;">Sesiones de hoy</div>
                                        </div>
                                        <div class="btn-icon-back dashboard-icons" style="background-image:url('../img/icons/session-iceblue.svg');"></div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </center>
                </td>
            </tr>
        </table>
<tr>
    <td colspan="4">
        <table width="100%" border="0" class="dashbord-tables">
            <tr>
                <td>
                    <p style="padding:10px;padding-left:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                        Próximas Citas hasta el <?php echo date("l", strtotime("+1 week")); ?>
                    </p>
                    <p style="padding-bottom:19px;padding-left:50px;font-size:15px;font-weight:500;color:#212529e3;line-height:20px;">
                        Acceso rápido a las próximas citas durante 7 días.<br>
                        Más detalles disponibles en la sección @Appointment.
                    </p>
                </td>
                <td>
                    <p style="text-align:right;padding:10px;padding-right:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                        Próximas Sesiones hasta el <?php echo date("l", strtotime("+1 week")); ?>
                    </p>
                    <p style="padding-bottom:19px;text-align:right;padding-right:50px;font-size:15px;font-weight:500;color:#212529e3;line-height:20px;">
                        Acceso rápido a las próximas sesiones programadas durante 7 días.<br>
                        Agregar, eliminar y otras funcionalidades disponibles en la sección @Schedule.
                    </p>
                </td>
            </tr>

            <tr>
                <!-- Tabla de citas -->
                <td width="50%">
                    <center>
                        <div class="abc scroll" style="height:200px;">
                            <table width="85%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin" style="font-size:12px;">Número de cita</th>
                                        <th class="table-headin">Paciente</th>
                                        <th class="table-headin">Doctor</th>
                                        <th class="table-headin">Sesión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $nextweek = date("Y-m-d", strtotime("+1 week"));
                                    $sqlmain = "SELECT appointment.appoid, schedule.scheduleid, schedule.title, doctor.docname, patient.pname, schedule.scheduledate, schedule.scheduletime, appointment.apponum, appointment.appodate
                                                FROM schedule
                                                INNER JOIN appointment ON schedule.scheduleid = appointment.scheduleid
                                                INNER JOIN patient ON patient.pid = appointment.pid
                                                INNER JOIN doctor ON schedule.docid = doctor.docid
                                                WHERE schedule.scheduledate >= '$today' AND schedule.scheduledate <= '$nextweek'
                                                ORDER BY schedule.scheduledate DESC";
                                    $result = $database->query($sqlmain);

                                    if($result->num_rows == 0){
                                        echo '<tr><td colspan="4" style="text-align:center; padding:50px;">
                                                <img src="../img/notfound.svg" width="25%">
                                                <p>No se encontraron citas.</p>
                                                <a href="appointment.php"><button class="login-btn btn-primary-soft btn">Ver todas las citas</button></a>
                                              </td></tr>';
                                    } else {
                                        while($row = $result->fetch_assoc()){
                                            echo '<tr>
                                                    <td style="text-align:center;font-size:23px;font-weight:500;color:var(--btnnicetext);padding:20px;">'.$row["apponum"].'</td>
                                                    <td style="font-weight:600;">'.substr($row["pname"],0,25).'</td>
                                                    <td style="font-weight:600;">'.substr($row["docname"],0,25).'</td>
                                                    <td>'.substr($row["title"],0,15).'</td>
                                                  </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </center>
                </td>

                <!-- Tabla de sesiones -->
                <td width="50%" style="padding:0;">
                    <center>
                        <div class="abc scroll" style="height:200px;padding:0;margin:0;">
                            <table width="85%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin">Título de sesión</th>
                                        <th class="table-headin">Doctor</th>
                                        <th class="table-headin">Fecha & Hora</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sqlmain = "SELECT schedule.scheduleid, schedule.title, doctor.docname, schedule.scheduledate, schedule.scheduletime, schedule.nop
                                                FROM schedule
                                                INNER JOIN doctor ON schedule.docid = doctor.docid
                                                WHERE schedule.scheduledate >= '$today' AND schedule.scheduledate <= '$nextweek'
                                                ORDER BY schedule.scheduledate DESC";
                                    $result = $database->query($sqlmain);

                                    if($result->num_rows == 0){
                                        echo '<tr><td colspan="3" style="text-align:center; padding:50px;">
                                                <img src="../img/notfound.svg" width="25%">
                                                <p>No se encontraron sesiones.</p>
                                                <a href="schedule.php"><button class="login-btn btn-primary-soft btn">Ver todas las sesiones</button></a>
                                              </td></tr>';
                                    } else {
                                        while($row = $result->fetch_assoc()){
                                            echo '<tr>
                                                    <td style="padding:20px;">'.substr($row["title"],0,30).'</td>
                                                    <td>'.substr($row["docname"],0,20).'</td>
                                                    <td style="text-align:center;">'.substr($row["scheduledate"],0,10).' '.substr($row["scheduletime"],0,5).'</td>
                                                  </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </center>
                </td>
            </tr>

            <!-- Botones para mostrar todas -->
            <tr>
                <td>
                    <center>
                        <a href="appointment.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Ver todas las citas</button></a>
                    </center>
                </td>
                <td>
                    <center>
                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Ver todas las sesiones</button></a>
                    </center>
                </td>
            </tr>
        </table>
    </td>
</tr>
        </table> <!-- Cierre de dashbord-tables -->
        </center>
    </td>
</tr>
</table> <!-- Cierre del contenido principal -->
</div> <!-- Cierre dash-body -->
</div> <!-- Cierre container -->

</body>
</html>
