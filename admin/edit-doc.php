<?php    
// Importar base de datos
include("../connection.php");

if($_POST){
    $result= $database->query("select * from webuser");
    $name=$_POST['name'];
    $nic=$_POST['nic'];
    $oldemail=$_POST["oldemail"];
    $spec=$_POST['spec'];
    $email=$_POST['email'];
    $tele=$_POST['Tele'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $id=$_POST['id00'];
    
    if ($password == $cpassword){
        $error='3'; // Contraseña correcta por ahora
        $result= $database->query("select doctor.docid from doctor inner join webuser on doctor.docemail=webuser.email where webuser.email='$email';");

        if($result->num_rows == 1){
            $id2 = $result->fetch_assoc()["docid"];
        }else{
            $id2 = $id;
        }

        if($id2 != $id){
            $error='1'; // Ya existe un doctor con este correo
        } else {
            // Actualizar información del doctor
            $sql1 = "update doctor set docemail='$email', docname='$name', docpassword='$password', docnic='$nic', doctel='$tele', specialties=$spec where docid=$id;";
            $database->query($sql1);
            
            // Actualizar email en webuser
            $sql1 = "update webuser set email='$email' where email='$oldemail';";
            $database->query($sql1);

            $error= '4'; // Edición exitosa
        }
        
    } else {
        $error='2'; // Error: las contraseñas no coinciden
    }

} else {
    $error='3'; // Error general
}

// Redirigir al archivo doctors.php con mensajes en español
header("location: doctors.php?action=edit&error=".$error."&id=".$id);    
?>
