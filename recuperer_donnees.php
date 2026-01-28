<?php

//Fonction qui permet de recuperer les donnees d'un capteur
function recuperer_et_stocker_donnees($id_capteur) {
    $connexion = mysqli_connect("p:localhost", "phpmyadmin", "tp","honey_happybee");

    // Vérification de la connexion
    $url = 'http://192.168.4.1:8080/json.htm?type=devices&rid=' . $id_capteur;
    $ch_temp_hum = curl_init($url);
    curl_setopt($ch_temp_hum, CURLOPT_RETURNTRANSFER, 1);
    $output_temp_hum = curl_exec($ch_temp_hum);

    // Vérification de la réponse
    $json_temp_hum = json_decode($output_temp_hum);
    $temp = $json_temp_hum->result[0]->Temp;
    $humidity = $json_temp_hum->result[0]->Humidity;
    
    $date = date("Y-m-d");
    $heure_minute = date("H:i");

    // Insertion des données de température dans la base de données
    $sql_temp_hum = "INSERT INTO Donnees (TypeDonnee, Donnee, DateDonnee, HeureDonnee, IdCapteur) VALUES ('Température', ?, ?, ?, ?)";
    $stmt_temp_hum = mysqli_prepare($connexion, $sql_temp_hum);

    // Correction d'erreur (ne pas toucher)
    mysqli_stmt_bind_param($stmt_temp_hum, "dssi", $temp, $date, $heure_minute, $id_capteur);
    mysqli_stmt_execute($stmt_temp_hum);

    // Insertion des données d'humidité dans la base de données
    $sql_humidity = "INSERT INTO Donnees (TypeDonnee, Donnee, DateDonnee, HeureDonnee, IdCapteur) VALUES ('Humidité', ?, ?, ?, ?)";
    $stmt_humidity = mysqli_prepare($connexion, $sql_humidity);

    // Correction d'erreur (ne pas toucher)
    mysqli_stmt_bind_param($stmt_humidity, "dssi", $humidity, $date, $heure_minute, $id_capteur);
    mysqli_stmt_execute($stmt_humidity);

    mysqli_close($connexion);
    curl_close($ch_temp_hum);
}
?>