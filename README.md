Galeria zdjęć
Galeria internetowa w PHP i MongoDB. Użytkownicy mogą założyć konto, zalogować się i przesłać zdjęcia w formacie JPEG lub PNG. Aplikacja tworzy miniatury i nakłada tekstowe znaki wodne.
Uruchomienie lokalne
1. Zainstaluj PHP z rozszerzeniami mongodb i gd (z obsługą FreeType), Composer, Apache oraz MongoDB.
2. W katalogu z composer.json uruchom composer install. Ustaw dane lokalnej bazy w src/models/dbModel.php.
3. Ustaw src/web jako katalog publiczny Apache. Włącz mod_rewrite i obsługę reguł z .htaccess, a następnie zmień nazwę src/web/.htaccess.txt na .htaccess.
4. Sprawdź ścieżkę do czcionki DejaVu Sans w src/models/imageModel.php i nadaj PHP prawo zapisu w katalogu na zdjęcia.
Przed publikacją zastąp lokalne dane dostępowe do bazy wartościami przykładowymi.