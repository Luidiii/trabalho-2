<?php

function calculateDiscount($price){

    if($price > 200){
        return $price * 0.90;
    }

    return $price;
}

function validateGames($games){

    if(empty($games)){
        return false;
    }

    foreach($games as $game){

        if($game['preco'] < 0){
            return false;
        }
    }

    return true;
}

function filterByCategory($games, $category){

    $filtered = [];

    foreach($games as $game){

        if($game['categoria_id'] == $category){

            $filtered[] = $game;

        }
    }

    return $filtered;
}

?>