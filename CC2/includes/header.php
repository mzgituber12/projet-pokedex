
<?php
    if (isset($_SESSION['pseudo'])) {
        echo '<div class="line">';
        echo '<div class="slide_menu">';
        echo '<h4>' . htmlspecialchars($_SESSION['pseudo']) . '</h4>';
        echo '<div class="list">';
        echo '<a href="#historique">Historique des recherches</a>';
        echo '<a href="deconnexion.php">Déconnexion</a>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
    
    echo'<h1>Bienvenue sur le Pokedex</h1>';
    
