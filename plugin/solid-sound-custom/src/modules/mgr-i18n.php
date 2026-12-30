<?php
/**
 * Managers showcase in French and Ukrainian (30.12.2026, owner: «сделай перевод этих страниц на фр, укр»).
 * /fr/artists-for-managers/, /ua/artists-for-managers/ (other language prefixes show the English page). Artists' own texts are
 * not translated. ss_mgr_t( 'English' ) → the text in the page language; the language of a form post comes from its «lang» field.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
function ss_mgr_lang() {
	static $l = null; if ( null !== $l ) return $l;
	if ( isset( $_POST['lang'] ) ) { $x = sanitize_key( wp_unslash( $_POST['lang'] ) ); return $l = in_array( $x, array( 'fr', 'ua' ), true ) ? $x : 'en'; }
	$p = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	return $l = preg_match( '#^/(fr|ua)/#', $p, $m ) ? $m[1] : 'en';
}
function ss_mgr_url( $q = array() ) { $l = ss_mgr_lang(); return add_query_arg( array_filter( $q ), home_url( '/' . $l . '/artists-for-managers/' ) ); }
function ss_mgr_t( $s ) {
	static $D = array(
		'Artists for managers & bookers' => array( 'Artistes pour managers et bookers', 'Артисти для менеджерів і букерів' ),
		'Artists for managers & bookers | Solid Sound' => array( 'Artistes pour managers et bookers | Solid Sound', 'Артисти для менеджерів і букерів | Solid Sound' ),
		'DJs and producers our sound engineer listened to and recommends. Press ▶ to hear a set, ♥ to add an artist to your list. To book, press «Request» — we introduce you personally.' => array( 'Des DJ et producteurs écoutés et recommandés par notre ingénieur du son. Appuyez sur ▶ pour écouter un set, sur ♥ pour ajouter un artiste à votre liste. Pour réserver, appuyez sur «Demander» — nous vous mettons en relation personnellement.', 'Діджеї та продюсери, яких послухав і радить наш звукорежисер. Натисніть ▶, щоб послухати сет, ♥ — щоб додати артиста до свого списку. Щоб забукати, натисніть «Запит» — ми особисто вас познайомимо.' ),
		'Welcome!' => array( 'Bienvenue !', 'Вітаємо!' ), 'Your access is open. We also sent you a personal link for your other devices.' => array( 'Votre accès est ouvert. Nous vous avons aussi envoyé un lien personnel pour vos autres appareils.', 'Доступ відкрито. Ми також надіслали вам особисте посилання для інших пристроїв.' ),
		'Thank you!' => array( 'Merci !', 'Дякуємо!' ), 'We got your request and will get back to you soon.' => array( 'Nous avons bien reçu votre demande et revenons vers vous rapidement.', 'Ми отримали ваш запит і скоро відповімо.' ),
		'Something went wrong — please try again or write to info@solid-sound.net.' => array( 'Une erreur s’est produite — réessayez ou écrivez à info@solid-sound.net.', 'Щось пішло не так — спробуйте ще раз або напишіть на info@solid-sound.net.' ),
		'New artists are coming soon.' => array( 'De nouveaux artistes arrivent bientôt.', 'Нові артисти зовсім скоро.' ),
		'Search name or city' => array( 'Rechercher un nom ou une ville', 'Пошук: ім’я або місто' ), 'Search' => array( 'Rechercher', 'Пошук' ),
		'Region' => array( 'Région', 'Регіон' ), 'Type' => array( 'Type', 'Тип' ), 'Set length' => array( 'Durée du set', 'Тривалість сету' ), 'New this week' => array( 'Nouveaux cette semaine', 'Нові цього тижня' ),
		'Sort: newest' => array( 'Tri : récents', 'Сортувати: нові' ), 'Sort: BPM' => array( 'Tri : BPM', 'Сортувати: BPM' ), 'Sort: most requested' => array( 'Tri : plus demandés', 'Сортувати: найзатребуваніші' ),
		'< 1 h' => array( '< 1 h', '< 1 год' ), '1–1.5 h' => array( '1–1,5 h', '1–1,5 год' ), '1.5–2 h' => array( '1,5–2 h', '1,5–2 год' ), '2 h +' => array( '2 h +', '2 год +' ),
		'Europe' => array( 'Europe', 'Європа' ), 'Middle East' => array( 'Moyen-Orient', 'Близький Схід' ), 'Africa' => array( 'Afrique', 'Африка' ), 'North America' => array( 'Amérique du Nord', 'Північна Америка' ), 'Latin America' => array( 'Amérique latine', 'Латинська Америка' ), 'Asia' => array( 'Asie', 'Азія' ), 'Oceania' => array( 'Océanie', 'Океанія' ),
		'Genre' => array( 'Genre', 'Жанр' ), 'All' => array( 'Tous', 'Усі' ), 'New' => array( 'Nouveau', 'Нове' ),
		'Travels for gigs' => array( 'Se déplace pour les dates', 'Їздить на виступи' ), 'Local only' => array( 'Uniquement en local', 'Лише локально' ), 'Fee from €' => array( 'Cachet à partir de €', 'Гонорар від €' ),
		'h set' => array( 'h de set', 'год сету' ), 'min set' => array( 'min de set', 'хв сету' ), 'Live act' => array( 'Live', 'Лайв' ),
		'Add to my list' => array( 'Ajouter à ma liste', 'Додати до мого списку' ), 'Listen to the set' => array( 'Écouter le set', 'Слухати сет' ), 'Request this artist' => array( 'Demander cet artiste', 'Запит на артиста' ),
		'No artists match these filters.' => array( 'Aucun artiste ne correspond à ces filtres.', 'Немає артистів за цими фільтрами.' ), 'Clear filters' => array( 'Effacer les filtres', 'Скинути фільтри' ),
		'My list' => array( 'Ma liste', 'Мій список' ), 'Show' => array( 'Afficher', 'Показати' ), 'Show all' => array( 'Tout afficher', 'Показати всіх' ), 'Request these artists' => array( 'Demander ces artistes', 'Запит на цих артистів' ), 'Clear my list' => array( 'Vider ma liste', 'Очистити мій список' ),
		'Request' => array( 'Demande', 'Запит' ), 'Close' => array( 'Fermer', 'Закрити' ), 'Your name and venue / agency' => array( 'Votre nom et lieu / agence', 'Ваше ім’я та заклад / агенція' ), 'E-mail, phone or Instagram' => array( 'E-mail, téléphone ou Instagram', 'Пошта, телефон або Instagram' ),
		'Date, city, set length, fee… (optional)' => array( 'Date, ville, durée du set, cachet… (facultatif)', 'Дата, місто, тривалість сету, гонорар… (необов’язково)' ), 'Send request' => array( 'Envoyer la demande', 'Надіслати запит' ),
		'artist' => array( 'artiste', 'артист' ), 'artists' => array( 'artistes', 'артистів' ),
		/* access screen */
		'For club & festival bookers' => array( 'Pour les bookers de clubs et festivals', 'Для букерів клубів і фестивалів' ),
		'Artists for club bookers — get access' => array( 'Artistes pour bookers de clubs — accès', 'Артисти для букерів клубів — отримати доступ' ),
		'DJs and producers our sound engineer listened to and recommends' => array( 'Des DJ et producteurs écoutés et recommandés par notre ingénieur du son', 'Діджеї та продюсери, яких послухав і радить наш звукорежисер' ),
		'artists right now' => array( 'artistes en ce moment', 'артистів зараз' ),
		'Listen to their sets and ask us for an introduction. Free access for venue managers, bookers and promoters.' => array( 'Écoutez leurs sets et demandez-nous une mise en relation. Accès gratuit pour les managers de lieux, bookers et promoteurs.', 'Слухайте їхні сети й просіть нас познайомити. Безкоштовний доступ для менеджерів закладів, букерів і промоутерів.' ),
		'Hand-picked sets, sorted by genre' => array( 'Des sets choisis à la main, triés par genre', 'Сети, відібрані вручну, за жанрами' ), 'Listen straight on the page' => array( 'Écoute directe sur la page', 'Слухайте прямо на сторінці' ),
		'One tap to request an artist — we introduce you personally' => array( 'Un geste pour demander un artiste — nous vous présentons personnellement', 'Один дотик, щоб запросити артиста — ми особисто познайомимо' ),
		'Free early access' => array( 'Accès anticipé gratuit', 'Безкоштовний ранній доступ' ), 'Get access' => array( 'Obtenir l’accès', 'Отримати доступ' ),
		'Free for now. It may become paid later — managers who join now keep free access.' => array( 'Gratuit pour l’instant. L’accès pourra devenir payant — les managers inscrits maintenant le gardent gratuit.', 'Поки безкоштовно. Згодом доступ може стати платним — менеджери, які приєднаються зараз, залишаться безкоштовно.' ),
		'Please fill in all fields and accept the privacy policy.' => array( 'Merci de remplir tous les champs et d’accepter la politique de confidentialité.', 'Заповніть усі поля та погодьтеся з політикою конфіденційності.' ),
		'Your name' => array( 'Votre nom', 'Ваше ім’я' ), 'Company / agency / venue' => array( 'Société / agence / lieu', 'Компанія / агенція / заклад' ), 'E-mail' => array( 'E-mail', 'Пошта' ), 'Phone' => array( 'Téléphone', 'Телефон' ),
		'Instagram or website' => array( 'Instagram ou site web', 'Instagram або сайт' ), 'City, country' => array( 'Ville, pays', 'Місто, країна' ), 'Clubs and festivals you work with' => array( 'Clubs et festivals avec lesquels vous travaillez', 'Клуби та фестивалі, з якими ви працюєте' ),
		'Your role…' => array( 'Votre rôle…', 'Ваша роль…' ), 'Booker' => array( 'Booker', 'Букер' ), 'Promoter' => array( 'Promoteur', 'Промоутер' ), 'Club manager' => array( 'Manager de club', 'Менеджер клубу' ), 'Festival' => array( 'Festival', 'Фестиваль' ), 'Agency' => array( 'Agence', 'Агенція' ), 'Other' => array( 'Autre', 'Інше' ),
		'I agree to the %s: Solid Sound keeps these details to give me access and to introduce artists.' => array( 'J’accepte la %s : Solid Sound conserve ces informations pour me donner accès et me présenter des artistes.', 'Я погоджуюся з %s: Solid Sound зберігає ці дані, щоб надати доступ і знайомити з артистами.' ),
		'privacy policy' => array( 'politique de confidentialité', 'політикою конфіденційності' ),
		'Send me new artists by e-mail (max 2 a month, unsubscribe anytime).' => array( 'Envoyez-moi les nouveaux artistes par e-mail (2 par mois max, désinscription à tout moment).', 'Надсилайте мені нових артистів поштою (до 2 на місяць, відписатися можна будь-коли).' ),
		'Get access →' => array( 'Obtenir l’accès →', 'Отримати доступ →' ),
		'Access opens right away. We also e-mail you a personal link for your other devices.' => array( 'L’accès s’ouvre immédiatement. Nous vous envoyons aussi un lien personnel pour vos autres appareils.', 'Доступ відкривається одразу. Ми також надішлемо вам особисте посилання для інших пристроїв.' ),
		/* e-mail */
		'Your access to Solid Sound artists' => array( 'Votre accès aux artistes Solid Sound', 'Ваш доступ до артистів Solid Sound' ),
		"Hi %1\$s,\n\nThanks for joining. Here is your personal link to the artists page — open it on any device:\n%2\$s\n\nTo book an artist, press «Request this artist» on their card and we'll introduce you personally.\n\nThe Solid Sound team\nwww.solid-sound.net" => array(
			"Bonjour %1\$s,\n\nMerci de nous avoir rejoints. Voici votre lien personnel vers la page des artistes — ouvrez-le sur n’importe quel appareil :\n%2\$s\n\nPour réserver un artiste, appuyez sur «Demander cet artiste» sur sa fiche : nous vous présentons personnellement.\n\nL’équipe Solid Sound\nwww.solid-sound.net",
			"Вітаємо, %1\$s!\n\nДякуємо, що приєдналися. Ось ваше особисте посилання на сторінку артистів — відкривайте його на будь-якому пристрої:\n%2\$s\n\nЩоб забукати артиста, натисніть «Запит на артиста» на його картці — ми особисто вас познайомимо.\n\nКоманда Solid Sound\nwww.solid-sound.net" ),
	);
	$l = ss_mgr_lang(); if ( 'en' === $l || ! isset( $D[ $s ] ) ) return $s;
	return $D[ $s ][ 'fr' === $l ? 0 : 1 ];
}
function ss_mgr_e( $s ) { return esc_html( ss_mgr_t( $s ) ); }
