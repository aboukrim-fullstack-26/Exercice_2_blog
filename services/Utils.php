<?php

/**
 * Classe utilitaire : cette classe ne contient que des méthodes statiques qui peuvent être appelées
 * directement sans avoir besoin d'instancier un objet Utils.
 * Exemple : Utils::redirect('home'); 
 */
class Utils {
    /**
     * Convertit une date vers le format de type "Samedi 15 juillet 2023" en francais.
     * @param DateTime $date : la date à convertir.
     * @return string : la date convertie.
     */
    public static function convertDateToFrenchFormat($date): string
{
    // ===== DÉBUT DE CODE MODIFIÉ / AJOUTÉ PAR L'ÉTUDIANT =====
    // Objectif :
    // - Supporter l'absence de l'extension PHP "intl" (IntlDateFormatter).
    // - Accepter soit un DateTime/DateTimeInterface, soit une chaîne de date venant de MySQL.
    //
    // Le projet appelle parfois cette méthode avec une string (ex: "2023-09-06 16:28:24"),
    // donc on normalise en DateTime avant formatage.

    if ($date instanceof \DateTimeInterface) {
        $dt = new \DateTime($date->format('Y-m-d H:i:s'));
    } else {
        // Si $date est null ou vide, on retourne une chaîne vide pour éviter une erreur.
        if ($date === null || $date === '') {
            return '';
        }
        $dt = new \DateTime((string) $date);
    }

    // Si IntlDateFormatter est disponible, on l'utilise (formatage i18n).
    if (class_exists('IntlDateFormatter')) {
        $formatter = new \IntlDateFormatter(
            'fr_FR',
            \IntlDateFormatter::LONG,
            \IntlDateFormatter::NONE,
            $dt->getTimezone()->getName(),
            \IntlDateFormatter::GREGORIAN
        );

        $formatted = $formatter->format($dt);
        if ($formatted !== false) {
            return (string) $formatted;
        }
    }

    // Fallback (sans intl) : "j mois aaaa" en français
    $months = [
        1 => 'janvier', 2 => 'février', 3 => 'mars', 4 => 'avril',
        5 => 'mai', 6 => 'juin', 7 => 'juillet', 8 => 'août',
        9 => 'septembre', 10 => 'octobre', 11 => 'novembre', 12 => 'décembre'
    ];

    $day = (int) $dt->format('j');
    $monthNum = (int) $dt->format('n');
    $year = $dt->format('Y');

    return $day . ' ' . ($months[$monthNum] ?? $dt->format('m')) . ' ' . $year;
    // ===== FIN DE CODE MODIFIÉ PAR L'ÉTUDIANT =====
}

    /**
     * Redirige vers une URL.
     * @param string $action : l'action que l'on veut faire (correspond aux actions dans le routeur).
     * @param array $params : Facultatif, les paramètres de l'action sous la forme ['param1' => 'valeur1', 'param2' => 'valeur2']
     * @return void
     */
    public static function redirect(string $action, array $params = []) : void
    {
        $url = "index.php?action=$action";
        foreach ($params as $paramName => $paramValue) {
            $url .= "&$paramName=$paramValue";
        }
        header("Location: $url");
        exit();
    }

    /**
     * Cette méthode retourne le code js a insérer en attribut d'un bouton.
     * pour ouvrir une popup "confirm", et n'effectuer l'action que si l'utilisateur
     * a bien cliqué sur "ok".
     * @param string $message : le message à afficher dans la popup.
     * @return string : le code js à insérer dans le bouton.
     */
    public static function askConfirmation(string $message) : string
    {
        return "onclick=\"return confirm('$message');\"";
    }

    /**
     * Cette méthode protège une chaine de caractères contre les attaques XSS.
     * De plus, elle transforme les retours à la ligne en balises <p> pour un affichage plus agréable. 
     * @param string $string : la chaine à protéger.
     * @return string : la chaine protégée.
     */
    public static function format(string $string) : string
    {
        // Etape 1, on protège le texte avec htmlspecialchars.
        $finalString = htmlspecialchars($string, ENT_QUOTES);

        // Etape 2, le texte va être découpé par rapport aux retours à la ligne, 
        $lines = explode("\n", $finalString);

        // On reconstruit en mettant chaque ligne dans un paragraphe (et en sautant les lignes vides).
        $finalString = "";
        foreach ($lines as $line) {
            if (trim($line) != "") {
                $finalString .= "<p>$line</p>";
            }
        }
        
        return $finalString;
    }

    /**
     * Cette méthode permet de récupérer une variable de la superglobale $_REQUEST.
     * Si cette variable n'est pas définie, on retourne la valeur null (par défaut)
     * ou celle qui est passée en paramètre si elle existe.
     * @param string $variableName : le nom de la variable à récupérer.
     * @param mixed $defaultValue : la valeur par défaut si la variable n'est pas définie.
     * @return mixed : la valeur de la variable ou la valeur par défaut.
     */
    public static function request(string $variableName, mixed $defaultValue = null) : mixed
    {
        return $_REQUEST[$variableName] ?? $defaultValue;
    }

}
