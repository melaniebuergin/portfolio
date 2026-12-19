# IM5 Wordpress `Starter-Theme`
> Dieses Theme ist die Boilerplate für die Umsetzung eines eigenen Wordpress-Themes im IM5-Unterricht im HS26. Im Unterricht wird dieses Theme als Basis verwendet, um das eigene Theme zu entwickeln.

## Aufbau des Themes

### 🚧 Ordner `backend`
In diesem Ordner befinden sich alle Dateien, die für die Backend-Funktionen des Themes benötigt werden. Immer wenn es um Funktionalität geht, muss in diesem Ordner gearbeitet werden.

### 🏠 Ordner `frontend`
In diesem Ordner befinden sich alle Dateien, die mit dem Frontend der Webseite zusammenhängen. 

### 📚 Ordner `manuals`
In diesem Ordner sind Anleitungen für die verschiedenen Erweiterungen abgelegt, die man in diesem Theme machen kann. Natürlich kann das Theme auch anderweitig ausgebaut werden, diese Anleitungen decken einfach die "Standard-Erweiterungen" ab.

Die Anleitungen sind so konzipiert, dass auch eine KI sie lesen kann und bei der Entwicklung der Erweiterungen unterstützen kann.


## Projektdokumentation

### Kurzbeschreibung
Die Webseite ist die Vorlage für ein Portfolio. Sie besteht aus der Home-Seite, About-Seite, der Projektübersicht und den 2 möglichen Projektarten (Fotoprojekt oder Grafikprojekt).

Momentan enthält die Webseite fast nur Platzhalter Inhalte, weil es zeitlich nicht gereicht hat meine Projekte aufzuarbeiten und einzufügen.

Info Videoporjektseite: (zukünftiges to do)
Die Videoprojektseite ist noch nicht fertig. Ich habe diese eingeplant und getestet (exisitert bereits jedoch noch nicht gestylet). Ich habe mich aus zeitlichen Gründen entschieden nach dem erstellen der Fotoprojektseite und der Grafikprojektseite den Rest der Webseite zu bauen und am Schluss wenn notwenig diese Seite noch zu gestalten.


### Learnings
Ich hatte sehr viele Probleme mit diesem Projekt und es hat mich viel mehr Zeit gekostet als angenommen. 

Meine Hauptprobleme waren:
- verschiedene Projektseiten erstellen:
Lea hat den ganzen Ablauf anhand einer Seite gezeigt. Das Problem fing bei der bennenung des Slugs an. Im Video wird gesagt dieser muss "Projekt" heissen. Mir ist bewusst, dass man Slugs nur einmal verwendet ich verstand die erklärung aber so, dass dies nur mit dem angezeigten Link zusammenhängt. Das hat mir im nachhinen sehr viele Probleme verursacht und mich ein paar Stunden gekostet das Problem zu finden.

- einbinden von Bildern die nur als Gestaltungselemente dienen
Ich wollte Bilder einfügen, welche nicht bearbeitet werden können sondern fix zum design gehören. Dies wird leider nicht erklärt. Ich habe anfangs die Bilder im "assets" Ordner abgelegt, was für mich immernoch Sinn macht. Es wird nie erklärt wofür dieser Ordner sonst genutzt wird. Nach 5h schreiben mit ChatGPT und troubleshoting und testen von mehreren Varianten habe ich das Bild in die Wordpress Mediathek hochgeladen und von dort verknüpft.

- Klassen aus versehen gleich benannt
Ich habe auf meinen Projektseiten versehentlich Klassen gleich benannt. Es gab ein riesen Chaos.Ich werde in Zukunft besser darauf achten.

- Schwierige Designs sind schwer umsetzbar mit Wordpress
Learning mein ursprünglich geplantes Design für die Startseite, About-Seite und Projekübersicht war zu kompliziert, um dieses in Wordpress umzusetzen

- Javascript einbinden
Mein erster Ansatz war das eEstllen eines js-Files im Ordner Scripts. Natürlich hat das alleine nicht funktioniert ich habe mit ChatGPT versucht eine Lösung zu finden. Das hat nicht funktioniert. Ich habe mich dann in der Schule mit Studierenden ausgetauscht und wir haben zusammen verschiedenes getestet. Nichts hat funktioniert.
Ich habe wieder Stunden investiert, um dann herauszufinden, dass es eine Datei braucht, die diese Files lät.


- Zeitaufwand
Die Studenten die ihr Projekt in Wordpress umgesetzt haben, haben alle meines Wissens unverhältnismässig viel Zeit investiert verglichen mit den Vibecode Projekten. Es wurde für mich auf Dauer sehr deprimierend. Ich werde in Zukunft keine Wordpress Webseiten mehr umsetzen.



### Schwierigkeiten
Eine Menge. Ich bekam bei jedem Schritt Fehlermeldungen und die Fehlersuche war immer Mühsam. Meistens ging schon in einige Schritte vorher etwas schief und ich fand es dan erst später heraus...

#### Auswahl Wordpress oder Vibecoden:
Unserer Klasse wurde anfangs von den Dozenten empfohlen das Projekt in Wordpress umzusetzen. Im Verlauf des Semesters hatte ich sehr viele Probleme und Fragen, die ich gerne Lea gestellt hätte, weil anscheinend nicht alle Dozierenden Wordpress nutzen. 

Die Beratung bezüglich der Umsetzungsart (Wordpress oder Vibecoden) lief bei mir sehr holprig ab.
Von einem Dozent wurde mir nach dem Pitch empfohlen meine Website mit Wordpress zu coden. Als alles aufgesetzt war fragte mich ein anderer Dozent warum ich das so mache es sei viel mehr Aufwand...
Im grossen und ganzen war der Start ins Projekt nicht gut. Ich hätte mir gewünscht, dass sich die Dozenten einig sind, wenn sie uns beraten.

#### Projektumsetzung
Ich hatte sehr viele Probleme (siehe Learnings) während der Projektumsetzung. Es hat wirklich keinen Spass mehr gemacht und ich wusste ehrlichgesagt irgendwann nicht mehr, ob das Projekt überhaupt einmal fertig wird.


### Ressourcen
Ich habe mit den Videos von Lea gearbeitet und mit ChatGPT. 

Feedback Videos:
Anfangs gestaltet man in Figma eine Webseite im eigenen Design. Lea erklärt vieles sehr gut aber sobald das Projekt von ihrem abweicht wird es sehr schwierig nachzuvollziehen, wie man einzelne Dinge umsetzen muss.

Bsp.
- verschiedene Projektseiten
- einbinden von Bildern die nur als gestaltungselemente dienen
- Javascript einbinden

Leider hat es mit den Videos so mässig gut funktioniert. Daher habe ich ChatGPT zu Hife genommen, um mir Dinge zu erklären, Fehler im Code zu suchen und bim Coden zu helfen. Beim PHP und html Teil hat dies sehr gut funktioniert. Beim Css eher weniger. Dort musste ich das Responsive oft selber anpassen.
