In dieses Verzeichnis kommen Dateien fpr einzelne Parts des Designs, also:
* Header
* Footer
....

NICHT hier rein kommen 
* **Styles für einzelne Content Element Typen und Container Typen.**<br>
Diese sollten IMMER in dem jeweiligen Ordner des Typen liegen.
Um auch dort auf die in bootstrap.scss definierten Variablen zugreifen zu können, sollten diese auch als CSS Variablen zur Verfügung stehen.
Diese können dann unabhängig von SCSS genutzt werden.
* **Styles für einzelne HTML-Tags**
Die Styles für HTML-Tags (also Listen, Absätze...) kommen in *Styles*