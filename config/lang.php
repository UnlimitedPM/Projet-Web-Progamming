<?php
// config/lang.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
    if (in_array($lang, ['fr', 'en', 'de'])) {
        $_SESSION['lang'] = $lang;
    }
}

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

$translations = [
    'fr' => [
        // Navbar & Index
        'welcome' => 'Bienvenue',
        'online_users' => 'Utilisateurs en ligne',
        'history' => 'Consulter l\'historique de mes commandes',
        'cart' => 'Mon Panier',
        'add_to_cart' => 'Ajouter au panier',
        'stock' => 'En stock',
        'logout' => 'Déconnexion',
        'login' => 'Connexion',
        'our_products' => 'Nos Articles Disponibles',
        'last_login' => 'Dernière connexion',
        
        // Page Login (login.php)
        'login_title' => 'Connexion',
        'email_label' => 'Adresse e-mail',
        'password_label' => 'Mot de passe',
        'password_help' => 'Minimum 9 caractères, 1 majuscule, 1 minuscule, 1 chiffre.',
        '2fa_label' => 'Code de vérification 2FA',
        '2fa_help' => '⚠️ IMPORTANT : S\'il s\'agit de votre toute première connexion avec le mot de passe temporaire reçu, laissez cette case totalement VIDE. Elle ne servira qu\'après la configuration de votre QR Code.',
        'btn_connect' => 'Se connecter',
        'no_account' => 'Pas encore de compte ? S\'inscrire',
        'error_invalid' => '❌ Identifiants ou code 2FA incorrects.',
        
        // Page Register (register.php)
        'register_title' => 'Inscription',
        'btn_register' => 'Créer mon compte',
        'already_account' => 'Déjà un compte ? Se connecter',
        'error_exist' => '❌ Cette adresse e-mail est déjà utilisée.',
        'success_reg' => '✅ Inscription réussie ! Un mot de passe temporaire a été généré.',
        
        // Page Setup 2FA (setup_2fa.php)
        '2fa_setup_title' => 'Sécurisation de votre compte (2FA)',
        '2fa_step1' => 'Étape 1 : Téléchargez une application d\'authentification (comme Google Authenticator ou Authy) sur votre smartphone.',
        '2fa_step2' => 'Étape 2 : Scannez le QR Code ci-dessous avec l\'application de votre téléphone.',
        '2fa_step3' => 'Étape 3 : Entrez le code à 6 chiffres affiché par l\'application pour lier définitivement votre compte.',
        '2fa_code_placeholder' => 'Ex: 123456',
        'btn_validate_security' => 'Activer la sécurité et accéder au site',
        'error_2fa_code' => '❌ Code d\'authentification incorrect. Veuillez réessayer.',

        // Page Panier (cart.php)
        'cart_title' => 'Votre Panier',
        'cart_empty' => 'Votre panier est actuellement vide.',
        'cart_empty_sub' => 'Retournez sur la boutique pour ajouter des articles de test !',
        'view_products' => 'Voir les produits',
        'th_article' => 'Article',
        'th_price' => 'Prix Unitaire',
        'th_qty' => 'Quantité',
        'th_discount' => 'Remise',
        'th_subtotal' => 'Sous-total',
        'summary' => 'Résumé',
        'item_count' => 'Nombre d\'articles',
        'global_total' => 'Total Général',
        'rule_applied' => 'Règle appliquée : Vos remises augmentent automatiquement à chaque unité ajoutée !',
        'checkout_btn' => 'Passer à la commande',
        
        // Page Tunnel de commande (checkout.php)
        'checkout_title' => 'Finalisation de la commande',
        'shipping_method_title' => 'Mode de livraison',
        'dhl_label' => 'DHL Standard (3 à 5 jours ouvrés)',
        'dpd_label' => 'DPD Éco (5 à 7 jours ouvrés - Réduction 12€)',
        'express_label' => 'DHL Express (1 à 2 jours ouvrés - Surcharge +21€)',
        'gdpr_text' => 'J\'accepte les conditions générales de vente et je confirme que mes données personnelles et de connexion sont traitées conformément à la politique de protection des données du site. (Obligatoire)',
        'pay_btn' => 'Payer et valider ma commande',
        'subtotal_label' => 'Sous-total articles :',
        'shipping_label' => 'Frais de livraison :',
        'coupon_label' => 'Code Promo',
        'coupon_placeholder' => 'Entrez un code (Ex: PROMO10)',
        'coupon_btn' => 'Appliquer',
        
        // Page Historique (orders_history.php)
        'history_title' => 'Vos Commandes Passées',
        'history_empty' => 'Vous n\'avez pas encore passé de commande sur notre boutique.',
        'order_number' => 'Commande N°',
        'order_date' => 'Date',
        'order_shipping' => 'Livraison',
        'order_paid' => 'Montant payé :',
        'reorder_btn' => 'Same order again',

        // Page Remerciement (thankyou.php)
        'thankyou_title' => 'Commande validée avec succès !',
        'thankyou_sub' => 'Merci pour votre confiance. Votre commande a bien été enregistrée sous le numéro',
        'invoice_generated' => 'Votre facture HTML professionnelle a été générée avec succès dans le dossier',
        'back_shop' => 'Retourner à la boutique'
    ],
    'en' => [
        // Navbar & Index
        'welcome' => 'Welcome',
        'online_users' => 'Online users',
        'history' => 'Consult my order history',
        'cart' => 'My Cart',
        'add_to_cart' => 'Add to cart',
        'stock' => 'In stock',
        'logout' => 'Logout',
        'login' => 'Login',
        'our_products' => 'Our Available Products',
        'last_login' => 'Last login',

        // Page Login
        'login_title' => 'Sign In',
        'email_label' => 'Email address',
        'password_label' => 'Password',
        'password_help' => 'Minimum 9 characters, 1 uppercase, 1 lowercase, 1 number.',
        '2fa_label' => '2FA Verification Code',
        '2fa_help' => '⚠️ IMPORTANT: If this is your first login with the temporary password, leave this field completely EMPTY. It will only be needed after your QR Code setup.',
        'btn_connect' => 'Login',
        'no_account' => 'No account yet? Register here',
        'error_invalid' => '❌ Incorrect credentials or 2FA code.',
        
        // Page Register
        'register_title' => 'Registration',
        'btn_register' => 'Create my account',
        'already_account' => 'Already have an account? Sign In',
        'error_exist' => '❌ This email address is already in use.',
        'success_reg' => '✅ Registration successful! A temporary password has been generated.',
        
        // Page Setup 2FA
        '2fa_setup_title' => 'Secure Your Account (2FA)',
        '2fa_step1' => 'Step 1: Download an authenticator app (like Google Authenticator or Authy) on your smartphone.',
        '2fa_step2' => 'Step 2: Scan the QR Code below using your mobile app.',
        '2fa_step3' => 'Step 3: Enter the 6-digit code generated by the app to finalize the link.',
        '2fa_code_placeholder' => 'E.g. 123456',
        'btn_validate_security' => 'Enable security & access the shop',
        'error_2fa_code' => '❌ Invalid verification code. Please try again.',

        // Page Cart
        'cart_title' => 'Your Shopping Cart',
        'cart_empty' => 'Your cart is currently empty.',
        'cart_empty_sub' => 'Go back to the shop to add some test items!',
        'view_products' => 'View products',
        'th_article' => 'Item',
        'th_price' => 'Unit Price',
        'th_qty' => 'Quantity',
        'th_discount' => 'Discount',
        'th_subtotal' => 'Subtotal',
        'summary' => 'Summary',
        'item_count' => 'Number of items',
        'global_total' => 'Global Total',
        'rule_applied' => 'Applied rule: Your discounts increase automatically with each added unit!',
        'checkout_btn' => 'Proceed to checkout',
        
        // Page Tunnel de commande
        'checkout_title' => 'Checkout Finalization',
        'shipping_method_title' => 'Shipping Method',
        'dhl_label' => 'DHL Standard (3 to 5 business days)',
        'dpd_label' => 'DPD Eco (5 to 7 business days - 12€ Discount)',
        'express_label' => 'DHL Express (1 to 2 business days - 21€ Surcharge)',
        'gdpr_text' => 'I accept the general terms of sale and confirm that my personal data is processed in accordance with the site privacy policy. (Required)',
        'pay_btn' => 'Pay and validate my order',
        'subtotal_label' => 'Items subtotal:',
        'shipping_label' => 'Shipping costs:',
        'coupon_label' => 'Promo Code',
        'coupon_placeholder' => 'Enter a code (e.g. PROMO10)',
        'coupon_btn' => 'Apply',
        
        // Page History
        'history_title' => 'Your Past Orders',
        'history_empty' => 'You have not placed any orders on our shop yet.',
        'order_number' => 'Order #',
        'order_date' => 'Date',
        'order_shipping' => 'Shipping',
        'order_paid' => 'Amount paid:',
        'reorder_btn' => 'Same order again',

        // Page Remerciement
        'thankyou_title' => 'Order placed successfully!',
        'thankyou_sub' => 'Thank you for your purchase. Your order has been registered with number',
        'invoice_generated' => 'Your professional HTML invoice has been successfully generated in the folder',
        'back_shop' => 'Back to the shop'
    ],
    'de' => [
        // Navbar & Index
        'welcome' => 'Willkommen',
        'online_users' => 'Online-Benutzer',
        'history' => 'Meinen Bestellverlauf einsehen',
        'cart' => 'Warenkorb',
        'add_to_cart' => 'In den Warenkorb',
        'stock' => 'Auf Lager',
        'logout' => 'Abmelden',
        'login' => 'Einloggen',
        'our_products' => 'Unsere verfügbaren Produkte',
        'last_login' => 'Letzte Anmeldung',

        // Page Login
        'login_title' => 'Anmelden',
        'email_label' => 'E-Mail-Adresse',
        'password_label' => 'Passwort',
        'password_help' => 'Mindestens 9 Zeichen, 1 Großbuchstabe, 1 Kleinbuchstabe, 1 Zahl.',
        '2fa_label' => '2FA-Verifizierungscode',
        '2fa_help' => '⚠️ WICHTIG: Wenn dies Ihre erste Anmeldung mit dem temporären Passwort ist, lassen Sie dieses Feld komplett LEER. Es wird erst nach der Einrichtung Ihres QR-Codes benötigt.',
        'btn_connect' => 'Einloggen',
        'no_account' => 'Noch kein Konto? Hier registrieren',
        'error_invalid' => '❌ Falsche Anmeldedaten oder 2FA-Code.',
        
        // Page Register
        'register_title' => 'Registrierung',
        'btn_register' => 'Konto erstellen',
        'already_account' => 'Bereits registriert? Einloggen',
        'error_exist' => '❌ Diese E-Mail-Adresse wird bereits verwendet.',
        'success_reg' => '✅ Registrierung erfolgreich! Ein temporäres Passwort wurde generiert.',
        
        // Page Setup 2FA
        '2fa_setup_title' => 'Konto absichern (2FA)',
        '2fa_step1' => 'Schritt 1: Laden Sie eine Authentifizierungs-App (wie Google Authenticator oder Authy) auf Ihr Smartphone herunter.',
        '2fa_step2' => 'Schritt 2: Scannen Sie den unten stehenden QR-Code mit Ihrer mobilen App.',
        '2fa_step3' => 'Schritt 3: Geben Sie den von der App generierten 6-stelligen Code ein, um die Verknüpfung abzuschließen.',
        '2fa_code_placeholder' => 'Z.B. 123456',
        'btn_validate_security' => 'Sicherheit aktivieren & zum Shop gehen',
        'error_2fa_code' => '❌ Ungültiger Bestätigungscode. Bitte versuchen Sie es erneut.',

        // Page Panier
        'cart_title' => 'Ihr Warenkorb',
        'cart_empty' => 'Ihr Warenkorb ist derzeit leer.',
        'cart_empty_sub' => 'Gehen Sie zurück zum Shop, um Testartikel hinzuzufügen!',
        'view_products' => 'Produkte anzeigen',
        'th_article' => 'Artikel',
        'th_price' => 'Einzelpreis',
        'th_qty' => 'Menge',
        'th_discount' => 'Rabatt',
        'th_subtotal' => 'Zwischensumme',
        'summary' => 'Zusammenfassung',
        'item_count' => 'Anzahl der Artikel',
        'global_total' => 'Gesamtsumme',
        'rule_applied' => 'Angewendete Regel: Ihre Rabatte erhöhen sich automatisch mit jeder hinzugefügten Einheit!',
        'checkout_btn' => 'Zur Kasse gehen',
        
        // Page Tunnel de commande
        'checkout_title' => 'Bestellungsabschluss',
        'shipping_method_title' => 'Versandart',
        'dhl_label' => 'DHL Standard (3 bis 5 Werktage)',
        'dpd_label' => 'DPD Öko (5 bis 7 Werktage - 12€ Rabatt)',
        'express_label' => 'DHL Express (1 bis 2 Werktage - 21€ Zuschlag)',
        'gdpr_text' => 'Ich akzeptiere die Allgemeinen Geschäftsbedingungen und bestätige, dass meine Daten gemäß der Datenschutzrichtlinie verarbeitet werden. (Erforderlich)',
        'pay_btn' => 'Bezahlen und meine Bestellung bestätigen',
        'subtotal_label' => 'Zwischensumme Artikel:',
        'shipping_label' => 'Versandkosten:',
        'coupon_label' => 'Gutscheincode',
        'coupon_placeholder' => 'Code eingeben (z.B. PROMO10)',
        'coupon_btn' => 'Anwenden',
        
        // Page History
        'history_title' => 'Ihre bisherigen Bestellungen',
        'history_empty' => 'Sie haben noch keine Bestellungen in unserem Shop aufgegeben.',
        'order_number' => 'Bestellnummer #',
        'order_date' => 'Datum',
        'order_shipping' => 'Versand',
        'order_paid' => 'Bezahlter Betrag:',
        'reorder_btn' => 'Nochmal bestellen',

        // Page Remerciement
        'thankyou_title' => 'Bestellung erfolgreich abgeschlossen!',
        'thankyou_sub' => 'Vielen Dank für Ihr Vertrauen. Ihre Bestellung wurde unter der Nummer registriert',
        'invoice_generated' => 'Ihre professionelle HTML-Rechnung wurde erfolgreich im Ordner erstellt',
        'back_shop' => 'Zurück zum Shop'
    ]
];

function __($key) {
    global $translations, $current_lang;
    if (isset($translations[$current_lang][$key])) {
        return $translations[$current_lang][$key];
    }
    return $key;
}

function get_product_name($product) {
    global $current_lang;
    if ($current_lang === 'en' && !empty($product['name_en'])) {
        return $product['name_en'];
    }
    if ($current_lang === 'de' && !empty($product['name_de'])) {
        return $product['name_de'];
    }
    return $product['name'];
}