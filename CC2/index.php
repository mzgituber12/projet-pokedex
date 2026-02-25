<?php

session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokedex</title>
    <link rel="stylesheet" href="asset_css/style.css">
</head>
<body>
    <?php include('includes/header.php'); ?>
    <header></header>
    
    <?php 
    if (isset($_GET['message']) && !empty($_GET['message'])) {
        echo '<strong><p style="color: red; margin-left: 10rem">' . htmlspecialchars($_GET['message']) . '</p></stong>';
    }

    if (!isset($_SESSION['pseudo'])) {
        echo '<h2>Ouvrir une session utilisateur</h2>';
        echo '<div class="container">';
            echo '<form method="post" action="traitement.php" >';
                echo '<input type="text" name="pseudo" id="taille"/>';
                echo '<input type="hidden" name="identification" value="1" />';
                echo '<br>';
                echo '<input type="submit" value="Envoyer" id="taille" />';
            echo '</form>';
        echo '</div>';
    } else {

        echo '<h3 style="padding-left: 10rem;">Rechercher un Pokémon</h3> ';
        echo '<div class="container">';
            echo '<form method="get" action="traitement.php">';
                echo '<div class="form-group">';
                echo '<label for="nom">Nom :</label>';
                echo '<input type="text" name="nom" id="nom" />';
            echo '</div>';
            echo '<br>';
            echo '<div class="form-group">';
                echo '<label for="identifiant">Identifiant :</label>';
                echo '<input type="number" name="identifiant" id="identifiant" />';
            echo '</div>';
            echo '<input type="hidden" name="recherche" value="1" />';
            echo '<input type="submit" value="Rechercher" />';
            echo '</form>';
        echo '</div>';

      if (isset($_GET['id']) && is_numeric($_GET['id'])) {
          $id = $_GET['id'];
          if (isset($_SESSION['pokemons'][$id])) {
              $pokemon = $_SESSION['pokemons'][$id]['id_du_pokemon'];
              $_SESSION['historique'][$pokemon['id']] = $pokemon['name'];
              

                echo '<div class="texte">';
                echo '<img src="' . htmlspecialchars($pokemon['image']) . '" alt="' . htmlspecialchars($pokemon['name']) . '" ">';
                echo '<h3><strong>' . htmlspecialchars($pokemon['name']) . '</strong></h3>';
                echo '<p>Identifiant #' . htmlspecialchars($pokemon['id']) . '</p>';
                echo '<p>Génération : ' . htmlspecialchars($pokemon['generation']) . '</p>';
                echo '<p>Types :</p>';
              
                foreach ($pokemon['types'] as $type) {
                  if (!empty($type['name'])) {
                      echo '<li>' . htmlspecialchars($type['name']) . ' <img src="' . htmlspecialchars($type['image']) . '" alt="' . htmlspecialchars($type['name']) . '" style="width: 20px;"></li>';
                  }
                }
                echo '</div>';
              
             
          } else {
              echo '<p style="color:red;">Pokemon introuvable</p>';
          }
      }
  


  if (isset($_SESSION['historique']) && !empty($_SESSION['historique'])) {
    echo '<div class="texte">';
      echo '<h3>Historique des recherches</h3>';
      echo '<ul>';
      foreach ($_SESSION['historique'] as $id => $name) {
          echo '<li><a href="index.php?id=' . $id . '">' . htmlspecialchars($name) . '</a></li>';
      }
      echo '</ul>';
      echo '</div>';
  } 
  else {
        echo '<div class="texte">';
            echo '<h3 >Historique</h3>';
            echo '<p>Aucun Pokémon dans l\'historique</p>';
        echo '</div>';
  }
    
}
  ?>

</body>
</html>