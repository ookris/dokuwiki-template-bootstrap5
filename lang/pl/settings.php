<?php

/**
 * bootstrap5 template: configuration manager descriptions (pl)
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

$na = ['never' => 'Nigdy', 'logged' => 'Dla zalogowanych', 'always' => 'Zawsze'];

// Browser window title
$lang['browserTitle']             = 'Tytuł okna przeglądarki. <code>@TITLE@</code> to tytuł strony, <code>@WIKI@</code> to nazwa wiki (opcja <code>title</code>).';
$lang['browserTitleShowNS']       = 'Dodaj do tytułu okna nazwy nadrzędnych przestrzeni nazw.';
$lang['browserTitleCharSepNS']    = 'Znak oddzielający nazwy przestrzeni w tytule okna.';
$lang['browserTitleOrderNS']      = 'Kolejność nazw przestrzeni w tytule okna.';
$lang['browserTitleOrderNS_o_normal']  = 'Od strony do przestrzeni ogólnej (Windows 10 - Windows Desktop)';
$lang['browserTitleOrderNS_o_reverse'] = 'Od przestrzeni ogólnej do strony (Windows Desktop - Windows 10)';

// Layout
$lang['fluidContainer']           = 'Treść na pełną szerokość okna (zamiast stałej szerokości układu).';
$lang['fluidContainerBtn']        = 'Pokaż w górnym pasku przycisk przełączania szerokości strony.';
$lang['fixedTopNavbar']           = 'Górny pasek przyklejony do góry okna przy przewijaniu.';
$lang['sidebarPosition']          = 'Położenie panelu bocznego (opcja <code>sidebar</code>).';
$lang['sidebarPosition_o_left']   = 'Po lewej';
$lang['sidebarPosition_o_right']  = 'Po prawej';
$lang['sidebarShowPageTitle']     = 'Pokaż tytuł strony panelu bocznego.';
$lang['rightSidebar']             = 'Strona wiki z prawym panelem bocznym. Puste pole wyłącza prawy panel. Działa, gdy panel boczny jest po lewej.';
$lang['sidebarOnNavbar']          = 'Na telefonie pokaż zawartość panelu bocznego w menu górnego paska.';
$lang['offcanvasShowNavbar']      = 'Na telefonie pokaż w tym menu także odnośniki z górnego paska (strona <code>navbar</code>) nad panelem bocznym. Wyłącz, gdy panel boczny ma już te same odnośniki. Na stronach bez panelu bocznego odnośniki paska są zawsze.';
$lang['collapsibleSections']      = 'Na telefonie zwijaj sekcje 2. poziomu.';

// Light and dark theme
$lang['defaultTheme']             = 'Motyw strony dla odwiedzających, którzy nie wybrali motywu w przełączniku. Kolory obu motywów: menedżer stylów (wtyczka styling), pola „Motyw ciemny”.';
$lang['defaultTheme_o_auto']      = 'Automatyczny (jak w systemie odwiedzającego)';
$lang['defaultTheme_o_light']     = 'Jasny';
$lang['defaultTheme_o_dark']      = 'Ciemny';
$lang['themeSwitcher']            = 'Pokaż w górnym pasku przełącznik motywu (jasny, ciemny, automatyczny). Wybór zostaje w przeglądarce odwiedzającego (localStorage, bez plików cookie). Wyłączony przełącznik: wszyscy widzą motyw z opcji <code>defaultTheme</code>.';

// Top bar
$lang['showNavbar']               = 'Pokaż w górnym pasku menu ze strony wiki <code>navbar</code> (lista odnośników).';
$lang['showNavbar_o_logged']      = 'Dla zalogowanych';
$lang['showNavbar_o_always']      = 'Zawsze';
$lang['showSearchForm']           = 'Pokaż wyszukiwarkę w górnym pasku.';
$lang['disableSearchSuggest']     = 'Wyłącz podpowiedzi w wyszukiwarce.';
$lang['showHomePageLink']         = 'Pokaż w górnym pasku odnośnik do strony głównej.';
$lang['homePageURL']              = 'Własny adres dla odnośników do strony głównej. Puste pole: strona startowa wiki.';
$lang['showUserHomeLink']         = 'Pokaż odnośnik do strony domowej zalogowanego użytkownika.';
$lang['hideLoginLink']            = 'Ukryj przycisk logowania w górnym pasku (przydatne razem z <code>showLoginOnFooter</code>). Logowanie zostaje w menu narzędzi.';
$lang['showLoginOnFooter']        = 'Pokaż mały odnośnik logowania w stopce.';
$lang['navbarLabels']             = 'Przyciski górnego paska z podpisem (bez zaznaczenia: tylko ikona).';
$lang['navbarLabels_login']       = 'Logowanie';
$lang['navbarLabels_register']    = 'Rejestracja';
$lang['navbarLabels_admin']       = 'Administracja';
$lang['navbarLabels_tools']       = 'Narzędzia';
$lang['navbarLabels_user']        = 'Narzędzia użytkownika';
$lang['navbarLabels_site']        = 'Narzędzia witryny';
$lang['navbarLabels_page']        = 'Narzędzia strony';
$lang['navbarLabels_profile']     = 'Profil (nazwa przy menu zalogowanego użytkownika)';
$lang['navbarLabels_other']       = 'Inne (nieużywane w tym szablonie)';
$lang['showTools']                = 'Pokaż menu narzędzi w górnym pasku.';
$lang['individualTools']          = 'Narzędzia jako osobne menu (użytkownika, witryny, strony) zamiast jednego.';
$lang['showIndividualTool']       = 'Osobne menu narzędzi do pokazania (gdy <code>individualTools</code> jest włączone).';
$lang['showIndividualTool_user']  = 'Narzędzia użytkownika';
$lang['showIndividualTool_site']  = 'Narzędzia witryny';
$lang['showIndividualTool_page']  = 'Narzędzia strony';
$lang['showAdminMenu']            = 'Pokaż menu administracji w górnym pasku.';
$lang['notifyExtensionsUpdate']   = 'Pokaż administratorowi informację o dostępnych aktualizacjach rozszerzeń.';

// Page tools
$lang['showEditBtn']              = 'Pokaż przycisk edycji strony w pasku nad treścią (tylko w widoku strony).';
$lang['showPageTools']            = 'Pokaż grupę „Narzędzia strony” w menu narzędzi (edycja, historia, odnośniki, dyskusja, do góry).';

// Page info
$lang['showPageInfo']             = 'Pokaż pod treścią informacje o stronie.';
$lang['pageInfo']                 = 'Elementy informacji o stronie.';
$lang['pageInfo_filename']        = 'Nazwa pliku';
$lang['pageInfo_extension']       = 'Rozszerzenie pliku';
$lang['pageInfo_date']            = 'Data zmiany';
$lang['pageInfo_editor']          = 'Autor zmiany';
$lang['pageInfo_locked']          = 'Blokada edycji';
$lang['pageInfoDateFormat']       = 'Format daty w informacjach o stronie.';
$lang['pageInfoDateFormat_o_dformat'] = 'Format DokuWiki (opcja <code>dformat</code>)';
$lang['pageInfoDateFormat_o_human']   = 'Opisowy (np. „2 dni temu”)';
$lang['showPageId']               = 'Pokaż identyfikator strony (np. <code>wiki:syntax</code>).';
$lang['showWikiInfo']             = 'Pokaż w stopce nazwę, logo i opis wiki (opcje <code>title</code> i <code>tagline</code>).';
$lang['showBadges']               = 'Pokaż w stopce plakietki (licencja, DokuWiki).';

// Page icons
$lang['showPageIcons']            = 'Pokaż ikony przy treści strony.';
$lang['pageIcons']                = 'Ikony do pokazania.';
$lang['pageIcons_feed']           = 'Kanał RSS';
$lang['pageIcons_send-mail']      = 'Wyślij odnośnik e-mailem';
$lang['pageIcons_permalink']      = 'Stały odnośnik';
$lang['pageIcons_print']          = 'Drukuj';
$lang['pageIcons_help']           = 'Pomoc';
$lang['pageIcons_other']          = 'Inne (ignorowane, np. przeniesione z bootstrap3 <code>social-share</code>)';

// Table of contents
$lang['tocCollapsed']             = 'Spis treści domyślnie zwinięty.';
$lang['tocAffix']                 = 'Spis treści przyklejony przy przewijaniu strony.';
$lang['tocCollapseOnScroll']      = 'Zwijaj spis treści podczas przewijania.';
$lang['tocCollapseSubSections']   = 'Zwijaj podsekcje spisu treści.';
$lang['tocLayout']                = 'Położenie spisu treści.';
$lang['tocLayout_o_default']      = 'W treści strony';
$lang['tocLayout_o_navbar']       = 'W górnym pasku';

// Content
$lang['tableStyle']               = 'Wygląd tabel w treści.';
$lang['tableStyle_striped']       = 'Paski w wierszach';
$lang['tableStyle_bordered']      = 'Obramowanie komórek';
$lang['tableStyle_hover']         = 'Podświetlenie wiersza pod kursorem';
$lang['tableStyle_condensed']     = 'Mniejsze odstępy';
$lang['tableStyle_responsive']    = 'Przewijanie szerokich tabel na telefonie';
$lang['tableFullWidth']           = 'Tabele na pełną szerokość treści.';
$lang['useAnchorJS']              = 'Pokaż przy nagłówkach odnośniki do sekcji (kotwice).';

// Performance
$lang['iconSubset']               = 'Ikony z podzbioru Bootstrap Icons (ikony używane w szablonie i we wtyczce bs5wrapper, około 10 KB zamiast 220 KB). Pełny zestaw szablon wczytuje sam na stronach z ikoną spoza podzbioru, w edycji i podglądzie. Wyłączone: zawsze pełny zestaw.';
$lang['prefetchLinks']            = 'Wcześniejsze wczytywanie stron wiki (Speculation Rules, Chrome i Edge): strona pobiera się po chwili trzymania myszy nad odnośnikiem albo przy dotknięciu, więc otwiera się prawie od razu. Tylko dokument HTML, bez skryptów (statystyki w JS nie liczą takiego pobrania), tylko strony tej wiki bez parametrów w adresie. Każde pobranie to jedno żądanie do serwera, także gdy czytelnik nie kliknie. Nie działa przy włączonym śladzie odwiedzonych stron (<code>breadcrumbs</code>).';
$lang['backToTop']                = 'Przycisk „Do góry” w prawym dolnym rogu, widoczny po przewinięciu strony o wysokość okna (bez edycji i podglądu).';

// SEO
$lang['schemaOrgType']            = 'Typ strony w danych Schema.org.';

// Discussion
$lang['showDiscussion']           = 'Pokaż w narzędziach odnośnik do strony dyskusji.';
$lang['discussionPage']           = 'Strona dyskusji. <code>@ID@</code> to identyfikator bieżącej strony. Puste pole wyłącza odnośnik.';

// Avatars
$lang['useAvatar']                = 'Awatar zalogowanego użytkownika w górnym pasku. „Wyłączony”: zamiast zdjęcia ikona, bez połączeń z usługami awatarów. Przy Gravatarze i Libravatarze usługa dostaje skrót adresu e-mail, a przeglądarka pobiera z niej obrazek (chyba że <code>fetchsize</code> jest większe od zera, wtedy pobiera go serwer).';
$lang['useAvatar_o_off']          = 'Wyłączony';
$lang['useAvatar_o_gravatar']     = 'Gravatar';
$lang['useAvatar_o_libravatar']   = 'Libravatar';
$lang['gravatarURL']              = 'Adres usługi Gravatar.';
$lang['libravatarURL']            = 'Adres usługi Libravatar (lub zgodnej).';

// Custom code
$lang['customHeadCode']           = 'Własny kod HTML na końcu sekcji <code>&lt;head&gt;</code> (np. statystyki, reklamy, znaczniki weryfikacyjne). Baner zgody na pliki cookie wstaw jako pierwszy, przed kodem, który wymaga zgody. Kod trafia na stronę bez zmian.';
$lang['customFooterCode']         = 'Własna treść HTML w stopce. Odnośniki <code>&lt;a&gt;</code> wpisz każdy w nowym wierszu: na stronie będą w jednej linii, oddzielone znakiem z następnej opcji. Pusty wiersz zaczyna nową linię. Pozostały kod trafia na stronę bez zmian.';
$lang['footerLinkSeparator']      = 'Znak między odnośnikami w stopce, np. <code>|</code>, <code>·</code> lub <code>•</code>. Puste pole: sam odstęp.';
$lang['customBodyEndCode']        = 'Własne skrypty tuż przed <code>&lt;/body&gt;</code>. Kod trafia na stronę bez zmian.';
$lang['customCodeSkipForAdmin']   = 'Nie wstawiaj własnego kodu dla zalogowanych administratorów (statystyki nie liczą ich wizyt). Działanie kodu sprawdzaj po wylogowaniu.';

// "never / when logged in / always" labels
foreach (['showSearchForm', 'showTools', 'showEditBtn', 'showPageTools'] as $key) {
    foreach ($na as $value => $label) {
        $lang[$key . '_o_' . $value] = $label;
    }
}
unset($na, $key, $value, $label);
