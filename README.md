# Uppgift 4 - Skapa WordPress tema
Denna uppgift har gått ut på att skapa en dynamisk webbplats med WordPress som grund utifrån en design som jag skapade i en tidigare uppgift (se uppg3 - skapa statisk webbplats).

Webbplatsen ska ha inloggning för två olika typer av användare: en systemadministratör samt en redaktör. 

Admin ska ha full tillgång medan redaktör ska ha begränsad åtkomst: redaktör ska kunna uppdatera utvalda delar (jag valde att göra en så kallad Nyhetsredaktör).

Temat ska vara gjort så att användare utan kunskap av HTML och CSS ska kunna sköta om webbplatsen.

För uppgiften ska man installera de plugin som behövs eller som anses lämpliga för uppgiften.

## Webbplatsen
Webbplatsen Nat20 hittas här: https://studenter.miun.se/~mobr2500/writeable/ 

## Vidare funktionalitet
- Olika templates i temat.
- Ett kontaktformulär ska finnas.
- Möjlighet att skriva nyheter som summeras på bra ställe.
- Möjlighet att använda plugins och widgets.
- Möjlighet att kunna använda och sköta SEO
- Statistik över webbplatsens besökare

## Plugins
För uppgiften har följande plugins använts:
- Advanced Custom Fields (ACF): för att kunna skapa fält som en admin eller redaktör senare kan ändra text på webbplatsen.
- Custom Post Type UI: för att göra det möjligt att skapa specifika poster, exempelvis nya produkter.
- Forminator: för att skapa formulär och justera hur epost skickat via formulär ser ut/till vem det går.
- Media Sync: för att kunna föra in bilder till Wordpress (kunde inte göra det på egen hand)
- Members: för att justera användares roller och vad de får och inte får göra.
- Site Kit by Google: för att kunna se statistik över besökare.
- Yoast SEO: för att utvärdera och förbättra SEO. Går att använda direkt när man skriver en sida eller dylikt

> [!NOTE]
>  **OBS – MÄRK VÄL!**
> 
> Jag hade problem när jag skulle föra över temat till Wordpress. Bland annat kunde jag inte installera plugin direkt när jag är inne i Wordpress, och inte heller ladda upp bilder.
> 
> Det löstes efter många om och men genom att ta en omväg med installation/aktivering av plugins. Problemet kvarstår: vid installationsförsök blir jag förfrågad att ange lösenord till FTP eller SSH. När det är gjort...
> får jag samma fråga igen.
