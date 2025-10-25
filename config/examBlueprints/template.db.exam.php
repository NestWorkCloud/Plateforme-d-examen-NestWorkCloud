<?php

    // Paramètres de réussite d'examen : seuil minimum par catégorie + nombre d'axes d'amélioration tolérés
    $successCriteria = array(
        'categoryThreshold' => 60,
        'maxAllowedImprovements' => 2
    );

    // Structure explicite des catégories, exercices et sous-exercices de l’examen (avec pondération et données associées)
    $exercises = array(
        1 => array(
            'name' => 'Titre de la partie 1',
            'educationalObjective' => 'Objectif pédagogique de la partie 1',
            'scale' => 'Nombres de points de la partie 1',
            'durationOfTheTest' => '2h30',
            'categories' => array(
                1 => array(
                    'name' => 'Titre de la catégorie 1',
                    'educationalObjective' => 'Objectif pédagogique de la catégorie 1',
                    'scale' => 'Nombre de points de la catégorie 1',
                    'exercises' => array(
                        1 => array(
                            'name' => 'Titre de l\'exercice 1',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 1',
                            'scale' => 'Nombres de points de l\'exercice 1'
                        )
                    )
                ),
                2 => array(
                    'name' => 'Titre de la catégorie 2',
                    'educationalObjective' => 'Objectif pédagogique de la catégorie 2',
                    'scale' => 'Nombre de points de la catégorie 2',
                    'exercises' => array(
                        1 => array(
                            'name' => 'Titre de l\'exercice 1',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 1',
                            'scale' => 'Nombres de points de l\'exercice 1'
                        )
                    )
                )
            )
        ),
        2 => array(
            'name' => 'Titre de la partie 2',
            'educationalObjective' => 'Objectif pédagogique de la partie 2',
            'scale' => 'Nombres de points de la partie 2',
            'durationOfTheTest' => '2h30',
            'categories' => array(
                1 => array(
                    'name' => 'Titre de la catégorie 1',
                    'educationalObjective' => 'Objectif pédagogique de la catégorie 1',
                    'scale' => 'Nombre de points de la catégorie 1',
                    'exercises' => array(
                        1 => array(
                            'name' => 'Titre de l\'exercice 1',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 1',
                            'scale' => 'Nombres de points de l\'exercice 1'
                        ),
                        2 => array(
                            'name' => 'Titre de l\'exercice 2',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 2',
                            'scale' => 'Nombres de points de l\'exercice 2'
                        )
                    )
                ),
                2 => array(
                    'name' => 'Titre de la catégorie 2',
                    'educationalObjective' => 'Objectif pédagogique de la catégorie 2',
                    'scale' => 'Nombre de points de la catégorie 2',
                    'exercises' => array(
                        1 => array(
                            'name' => 'Titre de l\'exercice 1',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 1',
                            'scale' => 'Nombres de points de l\'exercice 1'
                        ),
                        2 => array(
                            'name' => 'Titre de l\'exercice 2',
                            'educationalObjective' => 'Objectif pédagogique de l\'exercice 2',
                            'scale' => 'Nombres de points de l\'exercice 2'
                        )
                    )
                )
            )
        )
    );
?>