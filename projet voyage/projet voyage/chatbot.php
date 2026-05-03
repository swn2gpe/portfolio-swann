<?php
// ParamÃ¨tres de connexion
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// EntrÃ©e utilisateur normalisÃ©e
$input = mb_strtolower($_GET['message'] ?? '', 'UTF-8');

// Fonction helper pour chercher plusieurs mots clÃ©s
function contains($haystack, $needles) {
    foreach ($needles as $needle) {
        if (mb_strpos($haystack, $needle) !== false) {
            return true;
        }
    }
    return false;
}

// Logique de rÃ©ponse
$response = "";
$matched = false;

// 1. Salutations
if (contains($input, ['bonjour', 'salut', 'hello', 'hi', 'coucou', 'bonsoir', 'hey'])) {
    $greetings = [
        "Bonjour ! ðŸ‘‹ Ravie de vous voir !<br>Je suis <b>Eve</b>, votre assistante voyage. Que puis-je faire pour vous ?",
        "Hey ! ðŸŒ Bienvenue chez Earth Travel !<br>PrÃªt(e) Ã  explorer le monde ? Dites-moi ce qui vous fait rÃªver !",
        "Salut ! âœ¨ Comment puis-je vous aider Ã  planifier votre prochaine aventure ?"
    ];
    $response = $greetings[array_rand($greetings)];
    $matched = true;
}

// 2. Merci / Politesse
elseif (contains($input, ['merci', 'thanks', 'super', 'parfait', 'gÃ©nial', 'genial', 'cool', 'top'])) {
    $thanks = [
        "Avec plaisir ! ðŸ˜Š N'hÃ©sitez pas si vous avez d'autres questions !",
        "Je suis lÃ  pour Ã§a ! ðŸŒŸ Besoin d'autre chose ?",
        "Content(e) de pouvoir aider ! âœˆï¸ Bon voyage !"
    ];
    $response = $thanks[array_rand($thanks)];
    $matched = true;
}

// 3. Au revoir
elseif (contains($input, ['bye', 'au revoir', 'Ã  bientÃ´t', 'a bientot', 'ciao', 'adieu'])) {
    $response = "Au revoir ! ðŸ‘‹ðŸŒ<br>Ã€ bientÃ´t sur Earth Travel. Bon voyage !";
    $matched = true;
}

// 4. Aide
elseif (contains($input, ['aide', 'help', 'comment Ã§a marche', 'fonctionne', 'que peux-tu faire', 'quoi faire'])) {
    $response = "Je peux vous aider sur plein de sujets ! ðŸ§­<br><br>";
    $response .= "ðŸŒ <b>Destinations</b> â€” DÃ©couvrir nos lieux<br>";
    $response .= "â˜€ï¸ <b>Climat</b> â€” MÃ©tÃ©o des destinations<br>";
    $response .= "ðŸŽ­ <b>ActivitÃ©s</b> â€” Que faire sur place<br>";
    $response .= "ðŸŽ« <b>RÃ©servation</b> â€” Comment rÃ©server<br>";
    $response .= "ðŸ’³ <b>Paiement</b> â€” Moyens de paiement<br>";
    $response .= "ðŸ“ž <b>Contact</b> â€” Nous joindre<br><br>";
    $response .= "<i>Essayez par exemple : Â« Quelles destinations proposez-vous ? Â»</i>";
    $matched = true;
}

// 5. Climat / MÃ©tÃ©o
elseif (contains($input, ['climat', 'meteo', 'mÃ©tÃ©o', 'temps qu\'il fait', 'saison', 'chaud', 'froid', 'pluie', 'soleil'])) {
    try {
        $stmt = $pdo->query("SELECT nom_destination, climat FROM destination LIMIT 6");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            $response = "â˜€ï¸ <b>Climat de nos destinations</b> :<br><br>";
            foreach ($data as $row) {
                $icon = 'ðŸŒ¤ï¸';
                $c = mb_strtolower($row['climat']);
                if (contains($c, ['tropical', 'chaud'])) $icon = 'ðŸŒ´';
                elseif (contains($c, ['froid', 'polaire'])) $icon = 'â„ï¸';
                elseif (contains($c, ['tempÃ©rÃ©', 'doux'])) $icon = 'ðŸƒ';
                elseif (contains($c, ['mÃ©dit', 'sec'])) $icon = 'â˜€ï¸';
                $response .= "$icon <b>{$row['nom_destination']}</b> â€” " . ucfirst($row['climat']) . "<br>";
            }
        } else {
            $response = "Je n'ai pas encore les donnÃ©es climatiques. Consultez nos destinations pour plus d'infos ! ðŸŒ";
        }
    } catch (Exception $e) {
        $response = "â˜€ï¸ Chaque destination a son propre charme climatique ! Consultez les fiches destinations pour plus de dÃ©tails.";
    }
    $matched = true;
}

// 6. ActivitÃ©s
elseif (contains($input, ['activitÃ©', 'activite', 'faire', 'loisir', 'visite', 'excursion', 'dÃ©couvrir'])) {
    try {
        $stmt_dest = $pdo->query("SELECT nom AS nom_destination, id_destination FROM destination");
        $destinations = $stmt_dest->fetchAll(PDO::FETCH_ASSOC);
        $found_dest = null;
        
        foreach ($destinations as $d) {
            if (contains($input, [mb_strtolower($d['nom_destination'])])) {
                $found_dest = $d;
                break;
            }
        }

        if ($found_dest) {
            $stmt = $pdo->prepare("SELECT nom FROM activitÃ© WHERE id_destination = ? LIMIT 6");
            $stmt->execute([$found_dest['id_destination']]);
            $activities = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if ($activities) {
                $response = "ðŸŽ­ <b>ActivitÃ©s Ã  {$found_dest['nom_destination']}</b> :<br><br>";
                foreach ($activities as $act) {
                    $response .= "âœ¦ " . htmlspecialchars($act) . "<br>";
                }
            } else {
                $response = "Je n'ai pas encore les activitÃ©s pour <b>{$found_dest['nom_destination']}</b>, mais je suis sÃ»re que c'est incroyable ! ðŸŒŸ";
            }
        } else {
            $response = "ðŸŽ­ Nous proposons des activitÃ©s variÃ©es !<br>PrÃ©cisez une destination pour en savoir plus.<br><br><i>Ex: Â« ActivitÃ©s Ã  Paris Â»</i>";
        }
    } catch (Exception $e) {
        $response = "ðŸŽ­ Nous proposons des activitÃ©s culturelles, sportives et de dÃ©tente dans toutes nos destinations !";
    }
    $matched = true;
}

// 7. Destinations / Pays
elseif (contains($input, ['pays', 'destination', 'aller', 'voyage', 'partir', 'oÃ¹', 'ou aller', 'proposez'])) {
    try {
        $stmt = $pdo->query("SELECT nom FROM destination LIMIT 8");
        $data = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if ($data) {
            $response = "ðŸŒ <b>Nos destinations</b> :<br><br>";
            foreach ($data as $d) {
                $response .= "âœˆï¸ " . htmlspecialchars($d) . "<br>";
            }
            $response .= "<br><a href='vols.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>ðŸ” Explorer les vols â†’</a>";
        } else {
            $response = "Nos destinations arrivent bientÃ´t ! Restez connectÃ© ðŸŒŸ";
        }
    } catch (Exception $e) {
        $response = "ðŸŒ DÃ©couvrez nos magnifiques destinations sur notre site !";
    }
    $matched = true;
}

// 8. RÃ©servation / Prix
elseif (contains($input, ['rÃ©server', 'reserver', 'rÃ©servation', 'reservation', 'prix', 'coÃ»t', 'tarif', 'acheter', 'panier', 'commander'])) {
    $response = "ðŸŽ« <b>Comment rÃ©server ?</b><br><br>";
    $response .= "1ï¸âƒ£ Explorez nos <b>destinations</b><br>";
    $response .= "2ï¸âƒ£ Cliquez sur Â« Voir les dÃ©tails Â»<br>";
    $response .= "3ï¸âƒ£ Ajoutez au <b>panier</b><br>";
    $response .= "4ï¸âƒ£ Finalisez le paiement ðŸ’³<br><br>";
    $response .= "<a href='dashboard.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>ðŸ“‹ Mon tableau de bord â†’</a>";
    $matched = true;
}

// 9. Contact
elseif (contains($input, ['contact', 'tÃ©lÃ©phone', 'mail', 'email', 'joindre', 'nous contacter', 'appeler'])) {
    $response = "ðŸ“ž <b>Nous contacter</b><br><br>";
    $response .= "ðŸ“§ Via notre <a href='contact_view.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>formulaire de contact</a><br>";
    $response .= "ðŸ“± Par tÃ©lÃ©phone : <b>01.23.45.67.89</b><br>";
    $response .= "â° Lun-Ven : 9h-18h";
    $matched = true;
}

// 10. Inscription / Compte
elseif (contains($input, ['compte', 'inscrire', 'inscription', 'connecter', 'login', 'register', 'connexion', 'profil'])) {
    $response = "ðŸ” <b>Votre espace personnel</b><br><br>";
    $response .= "ðŸ‘¤ <a href='inscription.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>CrÃ©er un compte</a><br>";
    $response .= "ðŸ”‘ <a href='login.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>Se connecter</a><br><br>";
    $response .= "<i>Un compte vous permet de sauvegarder vos rÃ©servations et favoris !</i>";
    $matched = true;
}

// 11. Paiement & SÃ©curitÃ©
elseif (contains($input, ['paiement', 'payer', 'carte', 'bancaire', 'visa', 'paypal', 'sÃ©curisÃ©', 'securise', 'cb'])) {
    $response = "ðŸ’³ <b>Paiement sÃ©curisÃ©</b><br><br>";
    $response .= "âœ… Carte bancaire (Visa, MasterCard)<br>";
    $response .= "âœ… PayPal<br>";
    $response .= "ðŸ”’ Toutes les transactions sont <b>100% sÃ©curisÃ©es</b>.";
    $matched = true;
}

// 12. Annulation & ProblÃ¨mes
elseif (contains($input, ['annuler', 'annulation', 'remboursement', 'rembourser', 'bug', 'probleme', 'problÃ¨me', 'marche pas', 'erreur'])) {
    $response = "âš ï¸ <b>Besoin d'aide ?</b><br><br>";
    $response .= "Pour une annulation ou un souci technique, contactez-nous via notre <a href='contact_view.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>formulaire</a> avec votre numÃ©ro de commande.<br><br>";
    $response .= "Nous vous rÃ©pondrons sous <b>24h</b> ! ðŸ•";
    $matched = true;
}

// 13. Bagages & FormalitÃ©s
elseif (contains($input, ['bagage', 'valise', 'passeport', 'visa', 'papier', 'document', 'formalitÃ©'])) {
    $response = "ðŸ§³ <b>Infos pratiques</b><br><br>";
    $response .= "ðŸ“„ VÃ©rifiez la validitÃ© de votre <b>passeport</b> (6 mois min.)<br>";
    $response .= "ðŸ§³ Bagages : selon la compagnie (23kg en gÃ©nÃ©ral)<br>";
    $response .= "ðŸ’¡ <i>Conseil : voyagez lÃ©ger et gardez l'essentiel en cabine !</i>";
    $matched = true;
}

// 14. Ã€ propos / L'Agence
elseif (contains($input, ['qui es-tu', 'agence', 'etudiant', 'projet', 'equipe', 'earth travel', 'a propos', 'prÃ©sente'])) {
    $response = "ðŸŒ <b>Earth Travel</b><br><br>";
    $response .= "Un projet Ã©tudiant passionnÃ© par le voyage et la technologie !<br>";
    $response .= "Notre mission : vous faire dÃ©couvrir le monde avec <b>simplicitÃ©</b> et <b>modernitÃ©</b>. âœ¨";
    $matched = true;
}

// 15. CroisiÃ¨res
elseif (contains($input, ['croisiÃ¨re', 'croisiere', 'bateau', 'mer', 'ocÃ©an', 'navire'])) {
    $response = "ðŸš¢ <b>Nos croisiÃ¨res</b><br><br>";
    $response .= "DÃ©couvrez nos offres de croisiÃ¨res pour des voyages inoubliables !<br><br>";
    $response .= "<a href='croisieres.php' style='color:#06b6d4; text-decoration:none; font-weight:600;'>ðŸŒŠ Voir les croisiÃ¨res â†’</a>";
    $matched = true;
}

// 16. Fun / Easter Eggs
elseif (contains($input, ['aimer', 't\'aime', 'marier', 'love', 'amour'])) {
    $response = "Aww c'est adorable ! ðŸ˜ŠðŸ’•<br>Je suis une IA, mais si j'avais un cÅ“ur, il battrait pour les voyages (et pour vous aider) !";
    $matched = true;
}
elseif (contains($input, ['blague', 'rire', 'drÃ´le', 'drole', 'humour'])) {
    $blagues = [
        "Pourquoi les plongeurs plongent-ils en arriÃ¨re ?<br>...<br>Parce que sinon ils tombent dans le bateau ! ðŸš¤ðŸ˜‚",
        "Que dit un avion quand il Ã©ternue ?<br>...<br>Boeing ! âœˆï¸ðŸ˜„",
        "Quel est le comble pour un voyageur ?<br>...<br>Avoir une vie sans destination ! ðŸŒðŸ˜‚"
    ];
    $response = $blagues[array_rand($blagues)];
    $matched = true;
}

// ============================================================
// FALLBACK - Si aucune rÃ¨gle ne correspond
// ============================================================
if (!$matched) {
    // Essayer LangChain/Python en fallback
    $aiResponse = callLangChain($input);
    
    // Si l'IA ne rÃ©pond pas correctement, message par dÃ©faut enrichi
    if (strpos($aiResponse, 'Erreur') !== false || empty(trim(strip_tags($aiResponse)))) {
        $fallbacks = [
            "Hmm, je ne suis pas sÃ»re d'avoir compris ðŸ¤”<br>Essayez de me demander des infos sur nos <b>destinations</b>, <b>activitÃ©s</b> ou <b>rÃ©servations</b> !",
            "Je n'ai pas bien compris votre demande ðŸ˜•<br>Vous pouvez me poser des questions sur :<br>âœˆï¸ Destinations â€¢ ðŸŽ­ ActivitÃ©s â€¢ ðŸŽ« RÃ©servation â€¢ â˜€ï¸ Climat",
            "DÃ©solÃ©e, je n'ai pas la rÃ©ponse Ã  Ã§a !<br>Mais je peux vous aider avec les <b>voyages</b>, <b>rÃ©servations</b> et <b>activitÃ©s</b> ! ðŸŒ"
        ];
        $response = $fallbacks[array_rand($fallbacks)];
    } else {
        $response = $aiResponse;
    }
}

echo $response;

// Fonction pour appeler LangChain via Python
function callLangChain($userMessage) {
    // Chemin absolu vers le script Python
    // IMPORTANT : Sur WAMP, il faut souvent le chemin complet vers python.exe si ce n'est pas dans le PATH
    // Si cela ne marche pas, essayez "C:\\Python312\\python.exe" au lieu de juste "python"
    $pythonScript = __DIR__ . '\chatbot_ai\brain.py';
    
    // SÃ©curisation de l'argument
    $arg = escapeshellarg($userMessage);
    
    // Commande : python "chemin/vers/brain.py" "message"
    // 2>&1 permet de capturer les erreurs standards aussi
    $command = "python " . escapeshellarg($pythonScript) . " " . $arg . " 2>&1";
    
    $output = shell_exec($command);
    
    // Parsing du rÃ©sultat JSON renvoyÃ© par Python
    $result = json_decode($output, true);
    
    if (isset($result['response'])) {
        return nl2br(htmlspecialchars($result['response']));
    } elseif (isset($result['error'])) {
        return "<i>Erreur IA : " . $result['error'] . "</i>";
    } else {
        // Fallback si le Python plante ou ne renvoie pas de JSON valide
        return "<i>Erreur technique (Python/LangChain) - VÃ©rifiez que les modules sont installÃ©s.</i>";
    }
}

/* 
// ANCIEN CODE OPENAI (GardÃ© en archives)
function callOpenAI($userMessage, $apiKey) { ... }
*/
/*
        return "Erreur API (" . $response['error']['type'] . ") : " . $response['error']['message'];
    } else {
        return "RÃ©ponse inattendue du cerveau IA. ðŸ¤–";
    }
}
*/
?>

