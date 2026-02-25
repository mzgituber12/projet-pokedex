<?php
session_start();


if (isset($_POST['identification'])) {
    if (empty($_POST['pseudo'])) {
        header('Location: index.php?message=Le champ pseudo est vide !');
        exit; 
    }

    $_SESSION['pseudo'] = $_POST['pseudo'];
    $curl_request = curl_init();
    $api_url = 'https://tyradex.vercel.app/api/v1/pokemon';
    $connectionTimeout = 15; // en secondes
        
    curl_setopt_array($curl_request, [
    CURLOPT_URL => $api_url,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
    CURLOPT_CONNECTTIMEOUT => $connectionTimeout,
    ]);
    // récupération de la réponse (au format json)
    $response = curl_exec($curl_request);
    // conversion de la réponse sous forme de tableau php
    $response = json_decode($response, true);
    // Ce tableau est très volumineux et contient des données dont nous n'avons pas besoin
    // Nous allons le parcourir et pour créer un tableau 'pokemons' plus simple
    // Ce tableau sera structuré comme suit :
    $pokemons =  [];
    foreach($response as $value ){
    $pokemons[] = [
        'id_du_pokemon' => [
        'id' => $value['pokedex_id'] ?? null, 
        'generation' => $value['generation'] ?? null, 
        'category' => $value['category'] ?? null, 
        'name' => $value['name']['fr'] ?? null, 
        'image' => $value['sprites']['regular'] ?? null, 
        'image2' =>$value['sprites']['shiny'] ?? null,
            'types' => [
            [
                'name' => $value['types'][0]['name'] ?? null,
                'image' => $value['types'][0]['image'] ?? null
            ],
            [
                'name' => $value['types'][1]['name'] ?? null,
                'image' => $value['types'][1]['image'] ?? null
            ]
            ],
        ]
        ];
    }  
    $_SESSION['pokemons'] = $pokemons;
    
    header('Location: index.php');
    exit; 
}
if (isset($_GET['recherche'])) {
    if (empty($_GET['nom']) && empty($_GET['identifiant'])) {
        header("Location: index.php?message=Recherche vide");
        exit;
}elseif (!empty($_GET['nom'])) {
        $result = 'undefined';
        $nomRecherche = strtolower($_GET['nom']);  
        foreach ($_SESSION['pokemons'] as $index => $pokemon) {
            if (strtolower($pokemon['id_du_pokemon']['name']) == $nomRecherche) {  
                $result = $index;
                break;
            }
        }
        if ($result !== 'undefined') {
            setcookie('nom', $_GET['nom'], time() + 3600);
            header("Location: index.php?id=$result");
            exit;
        } else {
            header("Location: index.php?message=Pokemon non trouvé");
            exit;
        }
    }

    if (isset($_GET['identifiant']) && $_GET['identifiant'] !== '') {
    $identifiantRecherche = intval($_GET['identifiant']);
    $result = 'undefined';

    foreach ($_SESSION['pokemons'] as $index => $pokemon) {
        if ($pokemon['id_du_pokemon']['id'] == $identifiantRecherche) {
            $result = $index;
            break;
        }
    }

    if ($result !== 'undefined') {
        setcookie('identifiant', $_GET['identifiant'], time() + 3600);
        header("Location: index.php?id=$result");
        exit;
    } else {
        header("Location: index.php?message=Pokemon non trouvé");
        exit;
        }
    }
}

